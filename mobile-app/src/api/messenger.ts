import { api } from './client';

export type ChatContact = {
  id: number;
  name: string;
  email: string;
  unread_count: number;
  conversation_id: number | null;
};

export type ChatAttachment = {
  url: string;
  mime: string;
  name: string;
  size: number;
  type: string; // 'image' | 'file'
};

export type ChatMessage = {
  id: number;
  body: string;
  kind: string;
  created_at: string | null;
  delivered_at: string | null;
  read_at: string | null;
  mine: boolean;
  sender: { type: string; id: number; name: string | null };
  attachment: ChatAttachment | null;
};

export type OpenConversation = {
  conversation_id: number;
  contact: { id: number; name: string; email: string };
  messages: ChatMessage[];
};

export type ChatUploadFile = { uri: string; name: string; type: string };

export async function fetchContacts(): Promise<ChatContact[]> {
  const res = await api.get('/api/client/messenger/contacts');
  return res.data.contacts;
}

export async function openConversation(targetId: number): Promise<OpenConversation> {
  const res = await api.post('/api/client/messenger/open', { target_id: targetId });
  return res.data;
}

export async function sendMessage(
  conversationId: number,
  payload: { body?: string; file?: ChatUploadFile },
): Promise<ChatMessage> {
  if (payload.file) {
    const form = new FormData();
    form.append('conversation_id', String(conversationId));
    if (payload.body) {
      form.append('body', payload.body);
    }
    form.append('file', {
      uri: payload.file.uri,
      name: payload.file.name,
      type: payload.file.type,
    } as any);
    const res = await api.post('/api/client/messenger/send', form, {
      headers: { 'Content-Type': 'multipart/form-data' },
      timeout: 60000,
    });
    return res.data.message;
  }

  const res = await api.post('/api/client/messenger/send', {
    conversation_id: conversationId,
    body: payload.body,
  });
  return res.data.message;
}

export async function markRead(conversationId: number): Promise<void> {
  try {
    await api.post('/api/client/messenger/mark-read', { conversation_id: conversationId });
  } catch {
    // best-effort
  }
}

export async function ackDelivered(conversationId: number, messageId: number): Promise<void> {
  try {
    await api.post('/api/client/messenger/ack-delivered', {
      conversation_id: conversationId,
      message_id: messageId,
    });
  } catch {
    // best-effort
  }
}
