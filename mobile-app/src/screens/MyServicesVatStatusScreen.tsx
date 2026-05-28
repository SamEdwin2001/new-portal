import React, { useCallback, useContext, useState } from 'react';
import {
  ActivityIndicator,
  Alert,
  Linking,
  RefreshControl,
  ScrollView,
  StyleSheet,
  Text,
  TouchableOpacity,
  View,
} from 'react-native';
import { useFocusEffect, useNavigation } from '@react-navigation/native';
import { SidebarContext } from '../navigation/AppNavigator';
import { fetchVatStatus, VatServiceStatus } from '../api/myservices';

type BadgeStyle = { bg: string; text: string };

function badgeForStatus(status: string | null): BadgeStyle {
  switch (status) {
    case 'Document Collected':
      return { bg: '#3b82f6', text: '#fff' };
    case 'Processing':
      return { bg: '#0d6efd', text: '#fff' };
    case 'Submitted to FTA':
      return { bg: '#ffc107', text: '#000' };
    case 'Waiting for FTA':
      return { bg: '#0dcaf0', text: '#000' };
    case 'FTA Approved':
      return { bg: '#198754', text: '#fff' };
    default:
      return { bg: '#212529', text: '#fff' };
  }
}

export default function MyServicesVatStatusScreen() {
  const navigation = useNavigation<any>();
  const { open: openSidebar } = useContext(SidebarContext);

  const [data, setData] = useState<VatServiceStatus | null>(null);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const load = useCallback(async () => {
    setError(null);
    try {
      const res = await fetchVatStatus();
      setData(res);
    } catch (err: any) {
      setError(err?.response?.data?.message || err?.message || 'Failed to load');
    }
  }, []);

  useFocusEffect(
    useCallback(() => {
      (async () => {
        setLoading(true);
        await load();
        setLoading(false);
      })();
    }, [load]),
  );

  const onRefresh = useCallback(async () => {
    setRefreshing(true);
    await load();
    setRefreshing(false);
  }, [load]);

  const openFile = useCallback(async (url: string) => {
    try {
      await Linking.openURL(url);
    } catch {
      Alert.alert('Unable to open', 'Could not open this certificate.');
    }
  }, []);

  const badge = badgeForStatus(data?.status ?? null);

  return (
    <View style={styles.container}>
      <View style={styles.header}>
        <TouchableOpacity onPress={openSidebar} style={styles.menuBtn}>
          <Text style={styles.menuIcon}>☰</Text>
        </TouchableOpacity>
        <Text style={styles.headerTitle} numberOfLines={1}>
          VAT Registration Status
        </Text>
        <TouchableOpacity onPress={() => navigation.goBack()}>
          <Text style={styles.back}>Back</Text>
        </TouchableOpacity>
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
        <ScrollView
          contentContainerStyle={styles.scroll}
          refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} />}
        >
          <Text style={styles.pageTitle}>VAT Registration Status</Text>

          {data?.has_registration ? (
            <View style={styles.card}>
              <View style={styles.statusRow}>
                <Text style={styles.statusLabel}>Current Status: </Text>
                <View style={[styles.badge, { backgroundColor: badge.bg }]}>
                  <Text style={[styles.badgeText, { color: badge.text }]}>
                    {data.status}
                  </Text>
                </View>
              </View>

              {data.certificates.length > 0 ? (
                <>
                  <Text style={styles.sectionTitle}>Download Certificates</Text>
                  <View style={styles.list}>
                    {data.certificates.map((file, idx) => (
                      <View
                        key={file.path}
                        style={[
                          styles.listItem,
                          idx === data.certificates.length - 1 && styles.listItemLast,
                        ]}
                      >
                        <TouchableOpacity
                          style={styles.fileNameWrap}
                          onPress={() => openFile(file.url)}
                          activeOpacity={0.7}
                        >
                          <Text style={styles.fileName} numberOfLines={2}>
                            {file.name}
                          </Text>
                        </TouchableOpacity>
                        <TouchableOpacity
                          style={styles.downloadBtn}
                          onPress={() => openFile(file.url)}
                          activeOpacity={0.8}
                        >
                          <Text style={styles.downloadBtnText}>Download</Text>
                        </TouchableOpacity>
                      </View>
                    ))}
                  </View>
                </>
              ) : (
                <Text style={styles.noCerts}>No certificates uploaded.</Text>
              )}
            </View>
          ) : (
            <View style={styles.alertWarning}>
              <Text style={styles.alertWarningText}>
                No VAT Registration data found.
              </Text>
            </View>
          )}

          <View style={{ height: 30 }} />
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
  menuBtn: { padding: 4 },
  menuIcon: { fontSize: 22, color: '#0f172a' },
  headerTitle: { flex: 1, marginHorizontal: 12, fontSize: 15, fontWeight: '700', color: '#0f172a' },
  back: { color: '#6c757d', fontSize: 13, fontWeight: '600' },
  centered: { flex: 1, justifyContent: 'center', alignItems: 'center', padding: 24 },
  errorText: { color: '#b00020', marginBottom: 16, textAlign: 'center' },
  retryBtn: { backgroundColor: '#FEDF06', paddingHorizontal: 20, paddingVertical: 10, borderRadius: 6 },
  retryText: { fontWeight: '700', color: '#000' },
  scroll: { padding: 14 },
  pageTitle: { fontSize: 20, fontWeight: '800', color: '#0f172a', marginBottom: 16 },
  card: {
    backgroundColor: '#fff',
    borderRadius: 16,
    padding: 16,
    shadowColor: '#000',
    shadowOpacity: 0.05,
    shadowRadius: 12,
    shadowOffset: { width: 0, height: 4 },
    elevation: 2,
  },
  statusRow: { flexDirection: 'row', alignItems: 'center', flexWrap: 'wrap', marginBottom: 18 },
  statusLabel: { fontSize: 16, fontWeight: '700', color: '#0f172a' },
  badge: { paddingHorizontal: 10, paddingVertical: 4, borderRadius: 6 },
  badgeText: { fontSize: 13, fontWeight: '700' },
  sectionTitle: { fontSize: 16, fontWeight: '700', color: '#0f172a', marginBottom: 12 },
  list: {
    borderWidth: 1,
    borderColor: '#e5e7eb',
    borderRadius: 8,
    overflow: 'hidden',
  },
  listItem: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 14,
    paddingVertical: 12,
    borderBottomWidth: 1,
    borderBottomColor: '#e5e7eb',
    backgroundColor: '#fff',
  },
  listItemLast: { borderBottomWidth: 0 },
  fileNameWrap: { flex: 1, marginRight: 12 },
  fileName: { fontSize: 13, color: '#000', fontWeight: '500' },
  downloadBtn: {
    backgroundColor: '#0d6efd',
    paddingHorizontal: 14,
    paddingVertical: 8,
    borderRadius: 6,
  },
  downloadBtnText: { color: '#fff', fontSize: 13, fontWeight: '700' },
  noCerts: { fontSize: 14, color: '#6b7280' },
  alertWarning: {
    backgroundColor: '#fff3cd',
    borderColor: '#ffecb5',
    borderWidth: 1,
    borderRadius: 8,
    padding: 16,
  },
  alertWarningText: { color: '#664d03', fontSize: 14 },
});
