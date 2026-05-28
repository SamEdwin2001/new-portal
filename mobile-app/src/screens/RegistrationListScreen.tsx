import React, { useCallback, useContext, useState } from 'react';
import {
  ActivityIndicator,
  RefreshControl,
  ScrollView,
  StyleSheet,
  Text,
  TouchableOpacity,
  View,
} from 'react-native';
import { useFocusEffect, useNavigation, useRoute } from '@react-navigation/native';
import { SidebarContext } from '../navigation/AppNavigator';
import {
  fetchRegistration,
  RegistrationIndex,
  RegistrationModule,
} from '../api/registration';

export default function RegistrationListScreen() {
  const route = useRoute<any>();
  const navigation = useNavigation<any>();
  const { open: openSidebar } = useContext(SidebarContext);

  const module = (route.params?.module || 'vat') as RegistrationModule;

  const [data, setData] = useState<RegistrationIndex | null>(null);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const load = useCallback(async () => {
    setError(null);
    try {
      const res = await fetchRegistration(module);
      setData(res);
    } catch (err: any) {
      setError(err?.response?.data?.message || err?.message || 'Failed to load');
    }
  }, [module]);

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

  return (
    <View style={styles.container}>
      <View style={styles.header}>
        <TouchableOpacity onPress={openSidebar} style={styles.menuBtn}>
          <Text style={styles.menuIcon}>☰</Text>
        </TouchableOpacity>
        <Text style={styles.headerTitle} numberOfLines={1}>
          {data?.title || 'Registration'}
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
          <View style={styles.activityCard}>
            <View style={styles.activityHeader}>
              <Text style={styles.activityTitle}>
                {data?.title.split(' ')[0].toUpperCase()} — Activity Log
              </Text>
              {data?.updated_at ? (
                <Text style={styles.activityUpdated} numberOfLines={1}>
                  Updated {formatDate(data.updated_at)}
                </Text>
              ) : null}
            </View>

            {data?.documents.map((doc, idx) => {
              const isCompleted = doc.status === 'completed';
              return (
                <View
                  key={doc.key}
                  style={[
                    styles.docRow,
                    idx === (data?.documents.length || 0) - 1 && styles.docRowLast,
                  ]}
                >
                  <View
                    style={[
                      styles.statusDot,
                      isCompleted ? styles.dotSuccess : styles.dotPending,
                    ]}
                  >
                    <Text style={styles.statusDotText}>{isCompleted ? '✓' : '!'}</Text>
                  </View>
                  <View style={styles.docInfo}>
                    <Text style={styles.docLabel}>{doc.label}</Text>
                    <Text style={styles.docSubtitle} numberOfLines={2}>
                      Upload or edit {doc.label.toLowerCase()}
                    </Text>
                    <View style={styles.docMetaRow}>
                      <View
                        style={[
                          styles.pill,
                          isCompleted ? styles.pillCompleted : styles.pillPending,
                        ]}
                      >
                        <Text
                          style={[
                            styles.pillText,
                            isCompleted ? styles.pillTextCompleted : styles.pillTextPending,
                          ]}
                        >
                          {isCompleted ? 'Completed' : 'Pending'}
                        </Text>
                      </View>
                      {doc.files.length > 0 ? (
                        <Text style={styles.filesCount}>
                          {doc.files.length} file{doc.files.length === 1 ? '' : 's'}
                        </Text>
                      ) : null}
                    </View>
                  </View>
                  <TouchableOpacity
                    onPress={() =>
                      navigation.navigate('RegistrationDetail', {
                        module,
                        doc: doc.key,
                        label: doc.label,
                      })
                    }
                    style={[
                      styles.actionBtn,
                      isCompleted ? styles.actionBtnSuccess : styles.actionBtnPending,
                    ]}
                  >
                    <Text
                      style={[
                        styles.actionBtnText,
                        isCompleted ? styles.actionBtnTextSuccess : styles.actionBtnTextPending,
                      ]}
                    >
                      {isCompleted ? 'Edit / View' : 'Upload'}
                    </Text>
                  </TouchableOpacity>
                </View>
              );
            })}
          </View>
          <View style={{ height: 30 }} />
        </ScrollView>
      )}
    </View>
  );
}

function formatDate(iso: string): string {
  try {
    const d = new Date(iso);
    return d.toLocaleString('en-US', {
      month: 'short',
      day: 'numeric',
      year: 'numeric',
      hour: 'numeric',
      minute: '2-digit',
    });
  } catch {
    return iso;
  }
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
  activityCard: {
    backgroundColor: '#fff',
    borderRadius: 14,
    paddingVertical: 4,
    shadowColor: '#000',
    shadowOpacity: 0.05,
    shadowRadius: 12,
    shadowOffset: { width: 0, height: 4 },
    elevation: 2,
  },
  activityHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 16,
    paddingTop: 16,
    paddingBottom: 8,
  },
  activityTitle: { fontSize: 14, fontWeight: '700', color: '#0f172a', flex: 1, marginRight: 8 },
  activityUpdated: { fontSize: 11, color: '#64748b' },
  docRow: {
    flexDirection: 'row',
    alignItems: 'flex-start',
    paddingHorizontal: 16,
    paddingVertical: 14,
    borderBottomWidth: 1,
    borderBottomColor: '#f1f5f9',
  },
  docRowLast: { borderBottomWidth: 0 },
  statusDot: {
    width: 26,
    height: 26,
    borderRadius: 13,
    justifyContent: 'center',
    alignItems: 'center',
    marginRight: 12,
    marginTop: 2,
  },
  dotSuccess: { backgroundColor: '#16a34a' },
  dotPending: { backgroundColor: '#FEDF06' },
  statusDotText: { color: '#fff', fontSize: 14, fontWeight: '800' },
  docInfo: { flex: 1, marginRight: 8 },
  docLabel: { fontSize: 14, fontWeight: '700', color: '#0f172a' },
  docSubtitle: { fontSize: 12, color: '#6b7280', marginTop: 2 },
  docMetaRow: { flexDirection: 'row', alignItems: 'center', marginTop: 8, flexWrap: 'wrap' },
  pill: {
    paddingHorizontal: 10,
    paddingVertical: 3,
    borderRadius: 999,
    marginRight: 8,
  },
  pillCompleted: { backgroundColor: '#e8f7ee' },
  pillPending: { backgroundColor: '#fff4e6' },
  pillText: { fontSize: 11, fontWeight: '700' },
  pillTextCompleted: { color: '#1f7a3a' },
  pillTextPending: { color: '#a66800' },
  filesCount: { fontSize: 11, color: '#6b7280' },
  actionBtn: {
    paddingHorizontal: 12,
    paddingVertical: 8,
    borderRadius: 6,
    alignSelf: 'flex-start',
  },
  actionBtnSuccess: { backgroundColor: '#16a34a' },
  actionBtnPending: { backgroundColor: '#FEDF06' },
  actionBtnText: { fontSize: 12, fontWeight: '700' },
  actionBtnTextSuccess: { color: '#fff' },
  actionBtnTextPending: { color: '#000' },
});
