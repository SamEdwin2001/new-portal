import React, { useCallback, useEffect, useRef, useState } from 'react';
import {
  ActivityIndicator,
  Alert,
  FlatList,
  Image,
  KeyboardAvoidingView,
  Linking,
  Platform,
  StyleSheet,
  Text,
  TextInput,
  TouchableOpacity,
  View,
} from 'react-native';
import { useNavigation, useRoute } from '@react-navigation/native';
import { pick, types } from '@react-native-documents/picker';
import type { Pusher } from 'pusher-js';
import { useAuth } from '../auth/AuthContext';
import { createPusher } from '../realtime/pusher';
import {
  ackDelivered,
  ChatMessage,
  markRead,
  openConversation,
  sendMessage,
} from '../api/messenger';

export default function MessengerChatScreen() {
  const navigation = useNavigation<any>();
  const route = useRoute<any>();
  const { user } = useAuth();
  const myId = user?.id;

  const { targetId, name, email } = route.params as {
    targetId: number;
    name: string;
    email: string;
  };

  const [conversationId, setConversationId] = useState<number | null>(null);
  const [messages, setMessages] = useState<ChatMessage[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [input, setInput] = useState('');
  const [sending, setSending] = useState(false);

  const listRef = useRef<FlatList<ChatMessage>>(null);

  const upsert = useCallback((msg: ChatMessage) => {
    setMessages(prev => (prev.some(m => m.id === msg.id) ? prev : [...prev, msg]));
  }, []);

  useEffect(() => {
    let mounted = true;
    (async () => {
      setLoading(true);
      setError(null);
      try {
        const res = await openConversation(targetId);
        if (!mounted) return;
        setConversationId(res.conversation_id);
        setMessages(res.messages);
        markRead(res.conversation_id);
      } catch (err: any) {
        if (mounted) {
          setError(err?.response?.data?.message || err?.message || 'Failed to load');
        }
      } finally {
        if (mounted) setLoading(false);
      }
    })();
    return () => {
      mounted = false;
    };
  }, [targetId]);

  useEffect(() => {
    if (!conversationId || !myId) return;
    let pusher: Pusher | null = null;
    let cancelled = false;
    const convName = `private-conversations.${conversationId}`;
    const userName = `private-users.client.${myId}`;

    (async () => {
      const p = await createPusher();
      if (cancelled) {
        p.disconnect();
        return;
      }
      pusher = p;

      const conv = p.subscribe(convName);
      conv.bind('MessageSent', (data: any) => {
        const incoming: ChatMessage = {
          id: data.id,
          body: data.body,
          kind: data.kind ?? 'text',
          created_at: data.created_at ?? null,
          delivered_at: data.delivered_at ?? null,
          read_at: data.read_at ?? null,
          mine:
            data.sender?.type === 'Client' && Number(data.sender?.id) === Number(myId),
          sender: data.sender,
          attachment: data.attachment ?? null,
        };
        upsert(incoming);
        if (!incoming.mine) {
          ackDelivered(conversationId, incoming.id);
          markRead(conversationId);
        }
      });

      const userCh = p.subscribe(userName);
      userCh.bind('MessageDelivered', (data: any) => {
        setMessages(prev =>
          prev.map(m =>
            m.id === data.message_id && !m.delivered_at
              ? { ...m, delivered_at: new Date().toISOString() }
              : m,
          ),
        );
      });
      userCh.bind('MessageRead', (data: any) => {
        const ids: number[] = Array.isArray(data.message_ids) ? data.message_ids : [];
        const upTo: number = data.read_up_to ?? (ids.length ? Math.max(...ids) : 0);
        const idSet = new Set(ids);
        setMessages(prev =>
          prev.map(m =>
            m.mine && !m.read_at && (idSet.has(m.id) || (upTo && m.id <= upTo))
              ? { ...m, read_at: new Date().toISOString() }
              : m,
          ),
        );
      });
    })();

    return () => {
      cancelled = true;
      if (pusher) {
        try {
          pusher.unsubscribe(convName);
          pusher.unsubscribe(userName);
        } catch {
          // ignore
        }
        pusher.disconnect();
      }
    };
  }, [conversationId, myId, upsert]);

  const handleSend = async () => {
    const body = input.trim();
    if (!body || !conversationId || sending) return;
    setSending(true);
    setInput('');
    try {
      const msg = await sendMessage(conversationId, { body });
      upsert(msg);
    } catch (err: any) {
      setInput(body);
      Alert.alert('Send failed', err?.response?.data?.message || err?.message || 'Try again.');
    } finally {
      setSending(false);
    }
  };

  const handlePickFile = async () => {
    if (!conversationId || sending) return;
    try {
      const results = await pick({ allowMultiSelection: false, type: [types.allFiles] });
      const f = results[0];
      if (!f) return;
      setSending(true);
      const msg = await sendMessage(conversationId, {
        file: { uri: f.uri, name: f.name ?? 'file', type: f.type ?? 'application/octet-stream' },
      });
      upsert(msg);
    } catch (err: any) {
      if (err?.code === 'OPERATION_CANCELED' || err?.code === 'DOCUMENT_PICKER_CANCELED') {
        return;
      }
      Alert.alert('Upload failed', err?.message || 'Could not send file.');
    } finally {
      setSending(false);
    }
  };

  const openAttachment = (url: string) => {
    Linking.openURL(url).catch(() =>
      Alert.alert('Unable to open', 'Could not open this attachment.'),
    );
  };

  const renderItem = ({ item, index }: { item: ChatMessage; index: number }) => {
    const prev = index > 0 ? messages[index - 1] : null;
    const showDate =
      !prev || !sameDay(prev.created_at, item.created_at);
    const att = item.attachment;
    const isImage = att && (att.type === 'image' || (att.mime || '').startsWith('image/'));

    return (
      <View>
        {showDate ? (
          <View style={styles.dateRow}>
            <Text style={styles.dateChip}>{dayLabel(item.created_at)}</Text>
          </View>
        ) : null}
        <View style={[styles.bubbleRow, item.mine ? styles.rowMine : styles.rowTheirs]}>
          <View style={[styles.bubble, item.mine ? styles.bubbleMine : styles.bubbleTheirs]}>
            {att ? (
              isImage ? (
                <TouchableOpacity onPress={() => openAttachment(att.url)} activeOpacity={0.85}>
                  <Image source={{ uri: att.url }} style={styles.attImage} resizeMode="cover" />
                </TouchableOpacity>
              ) : (
                <TouchableOpacity
                  style={[styles.fileChip, item.mine ? styles.fileChipMine : styles.fileChipTheirs]}
                  onPress={() => openAttachment(att.url)}
                  activeOpacity={0.8}
                >
                  <Text style={styles.fileIcon}>📎</Text>
                  <Text
                    style={[styles.fileName, item.mine ? styles.textMine : styles.textTheirs]}
                    numberOfLines={1}
                  >
                    {att.name}
                  </Text>
                </TouchableOpacity>
              )
            ) : null}

            {item.kind === 'text' && item.body ? (
              <Text style={[styles.bubbleText, item.mine ? styles.textMine : styles.textTheirs]}>
                {item.body}
              </Text>
            ) : null}

            <View style={styles.metaRow}>
              <Text style={[styles.time, item.mine ? styles.timeMine : styles.timeTheirs]}>
                {timeLabel(item.created_at)}
              </Text>
              {item.mine ? (
                <Text
                  style={[
                    styles.tick,
                    { color: item.read_at ? '#4ade80' : 'rgba(255,255,255,0.85)' },
                  ]}
                >
                  {item.delivered_at || item.read_at ? '✓✓' : '✓'}
                </Text>
              ) : null}
            </View>
          </View>
        </View>
      </View>
    );
  };

  return (
    <View style={styles.container}>
      <View style={styles.header}>
        <TouchableOpacity onPress={() => navigation.goBack()} style={styles.backBtn}>
          <Text style={styles.backIcon}>‹</Text>
        </TouchableOpacity>
        <View style={styles.headerAvatar}>
          <Text style={styles.headerAvatarText}>
            {(name || '?').trim().charAt(0).toUpperCase()}
          </Text>
        </View>
        <View style={{ flex: 1 }}>
          <Text style={styles.headerName} numberOfLines={1}>
            {name}
          </Text>
          <Text style={styles.headerEmail} numberOfLines={1}>
            {email}
          </Text>
        </View>
      </View>

      {loading ? (
        <View style={styles.centered}>
          <ActivityIndicator size="large" color="#FEDF06" />
        </View>
      ) : error ? (
        <View style={styles.centered}>
          <Text style={styles.errorText}>{error}</Text>
        </View>
      ) : (
        <KeyboardAvoidingView
          style={{ flex: 1 }}
          behavior={Platform.OS === 'ios' ? 'padding' : undefined}
          keyboardVerticalOffset={Platform.OS === 'ios' ? 90 : 0}
        >
          <FlatList
            ref={listRef}
            data={messages}
            keyExtractor={item => String(item.id)}
            renderItem={renderItem}
            contentContainerStyle={styles.listContent}
            onContentSizeChange={() => listRef.current?.scrollToEnd({ animated: true })}
            ListEmptyComponent={
              <Text style={styles.emptyChat}>No messages yet. Say hello!</Text>
            }
          />

          <View style={styles.inputBar}>
            <TouchableOpacity style={styles.fileBtn} onPress={handlePickFile} disabled={sending}>
              <Text style={styles.fileBtnIcon}>📎</Text>
            </TouchableOpacity>
            <TextInput
              style={styles.input}
              placeholder="Type a message..."
              placeholderTextColor="#94a3b8"
              value={input}
              onChangeText={setInput}
              multiline
            />
            <TouchableOpacity
              style={[styles.sendBtn, (!input.trim() || sending) && styles.sendBtnDisabled]}
              onPress={handleSend}
              disabled={!input.trim() || sending}
            >
              {sending ? (
                <ActivityIndicator size="small" color="#fff" />
              ) : (
                <Text style={styles.sendBtnText}>Send</Text>
              )}
            </TouchableOpacity>
          </View>
        </KeyboardAvoidingView>
      )}
    </View>
  );
}

function sameDay(a: string | null, b: string | null): boolean {
  if (!a || !b) return false;
  const da = new Date(a);
  const db = new Date(b);
  return (
    da.getFullYear() === db.getFullYear() &&
    da.getMonth() === db.getMonth() &&
    da.getDate() === db.getDate()
  );
}

function dayLabel(iso: string | null): string {
  if (!iso) return '';
  const d = new Date(iso);
  const today = new Date();
  const yesterday = new Date();
  yesterday.setDate(today.getDate() - 1);
  if (sameDay(iso, today.toISOString())) return 'Today';
  if (sameDay(iso, yesterday.toISOString())) return 'Yesterday';
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

function timeLabel(iso: string | null): string {
  if (!iso) return '';
  try {
    return new Date(iso).toLocaleTimeString('en-US', {
      hour: 'numeric',
      minute: '2-digit',
    });
  } catch {
    return '';
  }
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#eef2f7' },
  header: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#fff',
    paddingHorizontal: 10,
    paddingVertical: 10,
    borderBottomWidth: 1,
    borderBottomColor: '#edf2f7',
  },
  backBtn: { paddingHorizontal: 6, paddingVertical: 2 },
  backIcon: { fontSize: 30, color: '#0f172a', lineHeight: 32 },
  headerAvatar: {
    width: 38,
    height: 38,
    borderRadius: 19,
    backgroundColor: '#FEDF06',
    alignItems: 'center',
    justifyContent: 'center',
    marginHorizontal: 8,
  },
  headerAvatarText: { fontSize: 16, fontWeight: '800', color: '#000' },
  headerName: { fontSize: 15, fontWeight: '700', color: '#0f172a' },
  headerEmail: { fontSize: 11, color: '#64748b' },
  centered: { flex: 1, justifyContent: 'center', alignItems: 'center', padding: 24 },
  errorText: { color: '#b00020', textAlign: 'center' },
  listContent: { padding: 12, paddingBottom: 16 },
  emptyChat: { textAlign: 'center', color: '#94a3b8', marginTop: 40 },
  dateRow: { alignItems: 'center', marginVertical: 10 },
  dateChip: {
    fontSize: 11,
    color: '#475569',
    backgroundColor: '#dde5ee',
    paddingHorizontal: 10,
    paddingVertical: 3,
    borderRadius: 10,
    overflow: 'hidden',
  },
  bubbleRow: { flexDirection: 'row', marginBottom: 8 },
  rowMine: { justifyContent: 'flex-end' },
  rowTheirs: { justifyContent: 'flex-start' },
  bubble: {
    maxWidth: '80%',
    borderRadius: 14,
    paddingHorizontal: 12,
    paddingVertical: 8,
  },
  bubbleMine: { backgroundColor: '#3b82f6', borderBottomRightRadius: 4 },
  bubbleTheirs: {
    backgroundColor: '#fff',
    borderBottomLeftRadius: 4,
    borderWidth: 1,
    borderColor: '#e8edf3',
  },
  bubbleText: { fontSize: 14, lineHeight: 19 },
  textMine: { color: '#fff' },
  textTheirs: { color: '#0f172a' },
  metaRow: { flexDirection: 'row', alignItems: 'center', justifyContent: 'flex-end', marginTop: 3 },
  time: { fontSize: 10 },
  timeMine: { color: 'rgba(255,255,255,0.8)' },
  timeTheirs: { color: '#94a3b8' },
  tick: { fontSize: 11, marginLeft: 4, fontWeight: '700' },
  attImage: { width: 200, height: 150, borderRadius: 8, marginBottom: 4 },
  fileChip: {
    flexDirection: 'row',
    alignItems: 'center',
    borderRadius: 8,
    paddingHorizontal: 8,
    paddingVertical: 6,
    marginBottom: 4,
    maxWidth: 230,
  },
  fileChipMine: { backgroundColor: 'rgba(255,255,255,0.18)' },
  fileChipTheirs: { backgroundColor: '#f1f5f9' },
  fileIcon: { fontSize: 16, marginRight: 6 },
  fileName: { fontSize: 13, flexShrink: 1 },
  inputBar: {
    flexDirection: 'row',
    alignItems: 'flex-end',
    backgroundColor: '#fff',
    paddingHorizontal: 8,
    paddingVertical: 8,
    borderTopWidth: 1,
    borderTopColor: '#e8edf3',
  },
  fileBtn: {
    width: 40,
    height: 40,
    borderRadius: 20,
    backgroundColor: '#f1f5f9',
    alignItems: 'center',
    justifyContent: 'center',
    marginRight: 6,
  },
  fileBtnIcon: { fontSize: 18 },
  input: {
    flex: 1,
    maxHeight: 110,
    backgroundColor: '#f1f5f9',
    borderRadius: 20,
    paddingHorizontal: 14,
    paddingTop: 10,
    paddingBottom: 10,
    fontSize: 14,
    color: '#0f172a',
    marginRight: 6,
  },
  sendBtn: {
    backgroundColor: '#3b82f6',
    borderRadius: 20,
    paddingHorizontal: 18,
    height: 40,
    alignItems: 'center',
    justifyContent: 'center',
  },
  sendBtnDisabled: { backgroundColor: '#9cc1f7' },
  sendBtnText: { color: '#fff', fontWeight: '700', fontSize: 14 },
});
