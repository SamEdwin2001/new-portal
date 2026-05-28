import React, { useCallback, useEffect, useState } from 'react';
import {
  ActivityIndicator,
  Linking,
  ScrollView,
  StyleSheet,
  Switch,
  Text,
  TextInput,
  TouchableOpacity,
  View,
} from 'react-native';
import { useNavigation, useRoute } from '@react-navigation/native';
import { pick, types } from '@react-native-documents/picker';
import {
  fetchRegistrationDoc,
  RegistrationDocDetail,
  RegistrationModule,
  saveRegistrationDoc,
  UploadFile,
} from '../api/registration';
import { useToast } from '../components/Toast';

type PickedFile = UploadFile & { size?: number | null };

export default function RegistrationDetailScreen() {
  const route = useRoute<any>();
  const navigation = useNavigation<any>();
  const toast = useToast();
  const module = route.params.module as RegistrationModule;
  const doc = route.params.doc as string;
  const labelFromParams = route.params.label as string | undefined;

  const [data, setData] = useState<RegistrationDocDetail | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  const [textValue, setTextValue] = useState('');
  const [picked, setPicked] = useState<PickedFile[]>([]);
  const [replace, setReplace] = useState(false);
  const [saving, setSaving] = useState(false);

  const load = useCallback(async () => {
    setError(null);
    try {
      const res = await fetchRegistrationDoc(module, doc);
      setData(res);
      setTextValue(res.text || '');
    } catch (err: any) {
      setError(err?.response?.data?.message || err?.message || 'Failed to load');
    }
  }, [module, doc]);

  useEffect(() => {
    (async () => {
      setLoading(true);
      await load();
      setLoading(false);
    })();
  }, [load]);

  const handlePickFiles = async () => {
    try {
      const results = await pick({
        allowMultiSelection: true,
        type: [types.pdf, types.images],
      });
      const mapped: PickedFile[] = results.map(r => ({
        uri: r.uri,
        name: r.name ?? 'file',
        type: r.type ?? 'application/octet-stream',
        size: r.size,
      }));
      setPicked(prev => [...prev, ...mapped]);
    } catch (err: any) {
      if (err?.code === 'OPERATION_CANCELED' || err?.code === 'DOCUMENT_PICKER_CANCELED') {
        return;
      }
      toast.show({
        type: 'error',
        title: 'Pick failed',
        message: err?.message || 'Could not pick files.',
      });
    }
  };

  const removePicked = (index: number) => {
    setPicked(prev => prev.filter((_, i) => i !== index));
  };

  const handleSave = async () => {
    const hasText = textValue.trim().length > 0 && textValue.trim() !== (data?.text || '');
    const hasFiles = picked.length > 0;
    if (!hasText && !hasFiles && !replace) {
      toast.show({
        type: 'info',
        title: 'Nothing to save',
        message: 'Enter text or pick at least one file to upload.',
      });
      return;
    }
    setSaving(true);
    try {
      const result = await saveRegistrationDoc(module, doc, {
        text: textValue.trim() || undefined,
        files: picked,
        replace,
      });
      setData(prev => (prev ? { ...prev, text: result.text, files: result.files } : prev));
      setPicked([]);
      setReplace(false);
      navigation.goBack();
      setTimeout(() => {
        toast.show({
          type: 'success',
          title: 'Saved successfully',
          message: 'Your changes have been uploaded.',
          autoDismissMs: 1800,
        });
      }, 250);
    } catch (err: any) {
      const msg = err?.response?.data?.message
        || err?.response?.data?.errors?.['files.0']?.[0]
        || err?.message
        || 'Save failed.';
      toast.show({ type: 'error', title: 'Save failed', message: msg });
    } finally {
      setSaving(false);
    }
  };

  const headerTitle = data?.label || labelFromParams || 'Document';

  return (
    <View style={styles.container}>
      <View style={styles.header}>
        <TouchableOpacity onPress={() => navigation.goBack()}>
          <Text style={styles.back}>← Back</Text>
        </TouchableOpacity>
        <Text style={styles.headerTitle} numberOfLines={1}>
          {headerTitle}
        </Text>
        <View style={{ width: 50 }} />
      </View>

      {loading ? (
        <View style={styles.centered}>
          <ActivityIndicator size="large" color="#FEDF06" />
        </View>
      ) : error ? (
        <View style={styles.centered}>
          <Text style={styles.errorText}>{error}</Text>
          <TouchableOpacity style={styles.retryBtn} onPress={load}>
            <Text style={styles.retryText}>Retry</Text>
          </TouchableOpacity>
        </View>
      ) : (
        <ScrollView contentContainerStyle={styles.scroll} keyboardShouldPersistTaps="handled">
          <View style={styles.card}>
            <Text style={styles.formTitle}>Upload {headerTitle}</Text>

            <Text style={styles.label}>Enter {headerTitle}</Text>
            <TextInput
              style={styles.input}
              placeholder="Enter text (optional)"
              placeholderTextColor="#9aa0a6"
              value={textValue}
              onChangeText={setTextValue}
              editable={!saving}
            />

            <Text style={styles.label}>Existing files</Text>
            {data?.files.length ? (
              data.files.map((f, i) => (
                <TouchableOpacity
                  key={`${f.path}-${i}`}
                  style={styles.fileRow}
                  onPress={async () => {
                    try {
                      await Linking.openURL(f.url);
                    } catch (e: any) {
                      toast.show({
                        type: 'error',
                        title: 'Cannot open file',
                        message: e?.message || 'No app available to open this file.',
                      });
                    }
                  }}
                >
                  <Text style={styles.fileName} numberOfLines={1}>
                    📄 {f.name}
                  </Text>
                  <Text style={styles.fileOpen}>Open</Text>
                </TouchableOpacity>
              ))
            ) : (
              <Text style={styles.emptyText}>No files uploaded yet.</Text>
            )}

            <Text style={[styles.label, { marginTop: 18 }]}>
              Upload Files (PDF / Image)
            </Text>
            <TouchableOpacity
              style={styles.dropZone}
              onPress={handlePickFiles}
              disabled={saving}
            >
              <Text style={styles.dropZoneIcon}>⬆</Text>
              <Text style={styles.dropZoneText}>
                Tap to select files (PDF, JPG, PNG)
              </Text>
              <Text style={styles.dropZoneHint}>You can select multiple.</Text>
            </TouchableOpacity>

            {picked.map((p, i) => (
              <View key={`${p.uri}-${i}`} style={styles.pickedRow}>
                <Text style={styles.pickedName} numberOfLines={1}>
                  ✓ {p.name}
                </Text>
                <TouchableOpacity onPress={() => removePicked(i)}>
                  <Text style={styles.removeText}>Remove</Text>
                </TouchableOpacity>
              </View>
            ))}

            {data?.files.length ? (
              <View style={styles.replaceRow}>
                <Switch
                  value={replace}
                  onValueChange={setReplace}
                  trackColor={{ true: '#FEDF06', false: '#dfe1e5' }}
                  thumbColor="#fff"
                  disabled={saving}
                />
                <Text style={styles.replaceLabel}>
                  Replace existing files (otherwise new files are appended)
                </Text>
              </View>
            ) : null}

            <TouchableOpacity
              style={[styles.submitBtn, saving && { opacity: 0.7 }]}
              onPress={handleSave}
              disabled={saving}
            >
              {saving ? (
                <ActivityIndicator color="#000" />
              ) : (
                <Text style={styles.submitText}>Submit</Text>
              )}
            </TouchableOpacity>
          </View>
        </ScrollView>
      )}
    </View>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#f7f9fc' },
  header: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    backgroundColor: '#fff',
    paddingHorizontal: 12,
    paddingVertical: 12,
    borderBottomWidth: 1,
    borderBottomColor: '#edf2f7',
  },
  headerTitle: { flex: 1, marginHorizontal: 12, fontSize: 15, fontWeight: '700', color: '#0f172a', textAlign: 'center' },
  back: { color: '#6c757d', fontSize: 13, fontWeight: '600' },
  centered: { flex: 1, justifyContent: 'center', alignItems: 'center', padding: 24 },
  errorText: { color: '#b00020', marginBottom: 16, textAlign: 'center' },
  retryBtn: { backgroundColor: '#FEDF06', paddingHorizontal: 20, paddingVertical: 10, borderRadius: 6 },
  retryText: { fontWeight: '700', color: '#000' },
  scroll: { padding: 14 },
  card: {
    backgroundColor: '#fff',
    borderRadius: 14,
    padding: 16,
    shadowColor: '#000',
    shadowOpacity: 0.05,
    shadowRadius: 12,
    shadowOffset: { width: 0, height: 4 },
    elevation: 2,
  },
  formTitle: { fontSize: 16, fontWeight: '800', color: '#0f172a', marginBottom: 14 },
  label: { fontSize: 13, fontWeight: '600', color: '#222', marginBottom: 6 },
  input: {
    borderWidth: 1,
    borderColor: '#dfe1e5',
    borderRadius: 6,
    paddingHorizontal: 12,
    paddingVertical: 10,
    fontSize: 14,
    color: '#111',
    marginBottom: 16,
    backgroundColor: '#fff',
  },
  fileRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingVertical: 10,
    paddingHorizontal: 12,
    backgroundColor: '#f1f5f9',
    borderRadius: 8,
    marginBottom: 6,
  },
  fileName: { flex: 1, marginRight: 8, fontSize: 13, color: '#0f172a' },
  fileOpen: { color: '#16a34a', fontWeight: '700', fontSize: 12 },
  emptyText: { color: '#9ca3af', fontSize: 13, fontStyle: 'italic' },
  dropZone: {
    borderWidth: 1.5,
    borderColor: '#FEDF06',
    borderStyle: 'dashed',
    borderRadius: 8,
    paddingVertical: 22,
    paddingHorizontal: 14,
    alignItems: 'center',
    backgroundColor: '#fffbe6',
  },
  dropZoneIcon: { fontSize: 22, marginBottom: 4 },
  dropZoneText: { fontSize: 13, fontWeight: '600', color: '#0f172a' },
  dropZoneHint: { fontSize: 11, color: '#6b7280', marginTop: 2 },
  pickedRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingVertical: 8,
    paddingHorizontal: 12,
    backgroundColor: '#e8f7ee',
    borderRadius: 6,
    marginTop: 8,
  },
  pickedName: { flex: 1, marginRight: 8, fontSize: 13, color: '#1f7a3a', fontWeight: '600' },
  removeText: { color: '#b91c1c', fontWeight: '700', fontSize: 12 },
  replaceRow: { flexDirection: 'row', alignItems: 'center', marginTop: 16 },
  replaceLabel: { flex: 1, marginLeft: 10, fontSize: 12, color: '#374151' },
  submitBtn: {
    backgroundColor: '#FEDF06',
    borderRadius: 8,
    paddingVertical: 14,
    alignItems: 'center',
    marginTop: 22,
  },
  submitText: { color: '#000', fontWeight: '700', fontSize: 15 },
});
