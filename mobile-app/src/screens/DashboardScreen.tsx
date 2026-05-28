import React, { useCallback, useContext, useEffect, useState } from 'react';
import {
  ActivityIndicator,
  Modal,
  Pressable,
  RefreshControl,
  ScrollView,
  StyleSheet,
  Text,
  TouchableOpacity,
  View,
} from 'react-native';
import { useNavigation } from '@react-navigation/native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';
import { api } from '../api/client';
import { useAuth } from '../auth/AuthContext';
import { SidebarContext } from '../navigation/AppNavigator';

type ServiceItem = { key: string; label: string; count: number };

type DashboardData = {
  profile: {
    id: number;
    name: string | null;
    email: string | null;
    phone: string | null;
    created_at: string | null;
  };
  summary: { label: string; value: number }[];
  vat_status: string | null;
  unread_messages: number;
  registrations: ServiceItem[];
  filings: ServiceItem[];
  business_setup: ServiceItem[];
  book_keeping: ServiceItem[];
};

const CARD_COLORS = [
  '#6366f1',
  '#ec4899',
  '#3b82f6',
  '#f97316',
  '#10b981',
  '#8b5cf6',
  '#f43f5e',
  '#0ea5e9',
  '#14b8a6',
  '#d946ef',
  '#22c55e',
  '#ef4444',
];

const SERVICE_ROUTES: Record<string, string> = {
  vat: 'VATRegistration',
  corporate_tax: 'CorporateTaxRegistration',
  custom: 'CustomRegistration',
  goaml: 'GoAMLRegistration',
  vat_return: 'VATReturnFiling',
  ct_return: 'CTReturnFiling',
  audit: 'Audit',
  new_to_country: 'BusinessSetupNewCountry',
  uae_resident: 'BusinessSetupUAEResident',
  trade_license: 'TradeLicenseRenewal',
  bank_mainland: 'BankAccountMainland',
  bank_freezone: 'BankAccountFreezone',
  visa: 'VisaApplication',
  backlog: 'BookKeepingBacklog',
  services: 'BookKeepingServices',
  vatfiling: 'BookKeepingVATFiling',
  ctfiling: 'BookKeepingCTFiling',
};

function badgeForStatus(status: string | null): { bg: string; text: string } {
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

function monthYear(iso: string | null): string {
  if (!iso) return '—';
  try {
    return new Date(iso).toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
  } catch {
    return '—';
  }
}

export default function DashboardScreen() {
  const { user, signOut } = useAuth();
  const { open: openSidebar } = useContext(SidebarContext);
  const navigation = useNavigation<any>();
  const insets = useSafeAreaInsets();
  const [data, setData] = useState<DashboardData | null>(null);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const [profileOpen, setProfileOpen] = useState(false);

  const load = useCallback(async () => {
    setError(null);
    try {
      const res = await api.get('/api/client/dashboard');
      setData(res.data);
    } catch (err: any) {
      setError(err?.response?.data?.message || err?.message || 'Failed to load');
    }
  }, []);

  useEffect(() => {
    (async () => {
      setLoading(true);
      await load();
      setLoading(false);
    })();
  }, [load]);

  const onRefresh = useCallback(async () => {
    setRefreshing(true);
    await load();
    setRefreshing(false);
  }, [load]);

  if (loading) {
    return (
      <View style={styles.centered}>
        <ActivityIndicator size="large" color="#FEDF06" />
      </View>
    );
  }

  if (error || !data) {
    return (
      <View style={styles.centered}>
        <Text style={styles.errorText}>{error || 'No data'}</Text>
        <TouchableOpacity style={styles.retryBtn} onPress={load}>
          <Text style={styles.retryText}>Retry</Text>
        </TouchableOpacity>
      </View>
    );
  }

  const displayName = data.profile.name || user?.name || 'User';
  const displayEmail = data.profile.email || user?.email || '';
  const avatarInitial = displayName.trim().charAt(0).toUpperCase() || 'U';
  const joinedDate = data.profile.created_at ? data.profile.created_at.slice(0, 10) : '—';

  const activeServices = [
    ...data.registrations,
    ...data.filings,
    ...data.business_setup,
    ...data.book_keeping,
  ]
    .filter(s => s.count > 0)
    .map(s => ({ ...s, route: SERVICE_ROUTES[s.key] }));

  const badge = badgeForStatus(data.vat_status);

  return (
    <>
      <ScrollView
        style={styles.screen}
        contentContainerStyle={styles.scroll}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} />}
      >
        <View style={styles.header}>
          <TouchableOpacity onPress={openSidebar} style={styles.menuBtn}>
            <Text style={styles.menuIcon}>☰</Text>
          </TouchableOpacity>
          <Text style={styles.headerTitle}>Dashboard</Text>
          <TouchableOpacity
            onPress={() => setProfileOpen(true)}
            activeOpacity={0.8}
            hitSlop={{ top: 8, bottom: 8, left: 8, right: 8 }}
          >
            <View style={styles.avatar}>
              <View style={styles.avatarIconHead} />
              <View style={styles.avatarIconBody} />
            </View>
          </TouchableOpacity>
        </View>

        {/* Hero greeting */}
        <View style={styles.hero}>
          <View style={styles.heroAvatar}>
            <Text style={styles.heroAvatarText}>{avatarInitial}</Text>
          </View>
          <View style={{ flex: 1 }}>
            <Text style={styles.heroHi}>Welcome back,</Text>
            <Text style={styles.heroName} numberOfLines={1}>
              {displayName}
            </Text>
            <Text style={styles.heroMeta}>Member since {monthYear(data.profile.created_at)}</Text>
          </View>
        </View>

        {/* VAT registration status */}
        {data.vat_status ? (
          <TouchableOpacity
            style={styles.linkCard}
            activeOpacity={0.8}
            onPress={() => navigation.navigate('MyServicesVatStatus')}
          >
            <View style={{ flex: 1 }}>
              <Text style={styles.linkCardTitle}>VAT Registration</Text>
              <View style={[styles.statusBadge, { backgroundColor: badge.bg }]}>
                <Text style={[styles.statusBadgeText, { color: badge.text }]}>
                  {data.vat_status}
                </Text>
              </View>
            </View>
            <Text style={styles.chevron}>›</Text>
          </TouchableOpacity>
        ) : null}

        {/* Messages */}
        <TouchableOpacity
          style={styles.linkCard}
          activeOpacity={0.8}
          onPress={() => navigation.navigate('Messenger')}
        >
          <View style={styles.msgIcon}>
            <Text style={styles.msgIconText}>✉</Text>
          </View>
          <View style={{ flex: 1 }}>
            <Text style={styles.linkCardTitle}>Messages</Text>
            <Text style={styles.linkCardSub}>
              {data.unread_messages > 0
                ? `${data.unread_messages} unread message${data.unread_messages === 1 ? '' : 's'}`
                : 'No unread messages'}
            </Text>
          </View>
          {data.unread_messages > 0 ? (
            <View style={styles.unreadBadge}>
              <Text style={styles.unreadBadgeText}>{data.unread_messages}</Text>
            </View>
          ) : null}
          <Text style={styles.chevron}>›</Text>
        </TouchableOpacity>

        {/* Active services */}
        {activeServices.length > 0 ? (
          <>
            <Text style={styles.sectionLabel}>Your Active Services</Text>
            <View style={styles.svcGrid}>
              {activeServices.map((s, idx) => (
                <TouchableOpacity
                  key={s.key}
                  style={[styles.svcCard, { backgroundColor: CARD_COLORS[idx % CARD_COLORS.length] }]}
                  activeOpacity={0.85}
                  disabled={!s.route}
                  onPress={() => s.route && navigation.navigate(s.route)}
                >
                  <Text style={styles.svcName} numberOfLines={2}>
                    {s.label}
                  </Text>
                  <View style={styles.svcFooter}>
                    <View style={styles.svcCount}>
                      <Text style={styles.svcCountText}>{s.count}</Text>
                    </View>
                    <Text style={styles.svcArrow}>›</Text>
                  </View>
                </TouchableOpacity>
              ))}
            </View>
          </>
        ) : null}

        <View style={{ height: 40 }} />
      </ScrollView>

      <Modal
        visible={profileOpen}
        transparent
        animationType="fade"
        onRequestClose={() => setProfileOpen(false)}
      >
        <View style={{ flex: 1 }}>
          <Pressable style={StyleSheet.absoluteFill} onPress={() => setProfileOpen(false)} />
          <View style={[styles.popup, { top: insets.top + 56 }]}>
            <View style={styles.popupHeader}>
              <View style={styles.popupAvatar}>
                <Text style={styles.popupAvatarText}>{avatarInitial}</Text>
              </View>
              <View style={styles.popupHeaderText}>
                <Text style={styles.popupName} numberOfLines={1}>
                  {displayName}
                </Text>
                <Text style={styles.popupEmail} numberOfLines={1}>
                  {displayEmail}
                </Text>
              </View>
            </View>

            <View style={styles.popupDivider} />

            <PopupRow label="Phone" value={data.profile.phone || '—'} />
            <PopupRow label="Joined" value={joinedDate} />

            <View style={styles.popupDivider} />

            <TouchableOpacity
              style={styles.logoutBtn}
              activeOpacity={0.8}
              onPress={() => {
                setProfileOpen(false);
                signOut();
              }}
            >
              <Text style={styles.logoutBtnText}>Log out</Text>
            </TouchableOpacity>
          </View>
        </View>
      </Modal>
    </>
  );
}

function PopupRow({ label, value }: { label: string; value: string }) {
  return (
    <View style={styles.popupRow}>
      <Text style={styles.popupRowLabel}>{label}</Text>
      <Text style={styles.popupRowValue} numberOfLines={1}>
        {value}
      </Text>
    </View>
  );
}

const styles = StyleSheet.create({
  screen: { flex: 1, backgroundColor: '#f7f9fc' },
  scroll: { flexGrow: 1, paddingBottom: 20, backgroundColor: '#f7f9fc' },
  centered: { flex: 1, justifyContent: 'center', alignItems: 'center', padding: 20, backgroundColor: '#f7f9fc' },
  errorText: { color: '#b00020', marginBottom: 16 },
  retryBtn: { backgroundColor: '#FEDF06', paddingHorizontal: 20, paddingVertical: 10, borderRadius: 6 },
  retryText: { fontWeight: '700', color: '#000' },
  header: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    backgroundColor: '#fff',
    paddingHorizontal: 16,
    paddingVertical: 14,
    borderBottomWidth: 1,
    borderBottomColor: '#edf2f7',
  },
  menuBtn: { padding: 4 },
  menuIcon: { fontSize: 22, color: '#0f172a' },
  headerTitle: { fontSize: 17, fontWeight: '700', color: '#0f172a' },
  avatar: {
    width: 36,
    height: 36,
    borderRadius: 18,
    backgroundColor: '#FEDF06',
    alignItems: 'center',
    justifyContent: 'center',
    overflow: 'hidden',
  },
  avatarIconHead: { width: 8, height: 8, borderRadius: 4, backgroundColor: '#000', marginBottom: 1.5 },
  avatarIconBody: {
    width: 14,
    height: 8,
    borderTopLeftRadius: 7,
    borderTopRightRadius: 7,
    backgroundColor: '#000',
  },

  hero: {
    flexDirection: 'row',
    alignItems: 'center',
    margin: 14,
    padding: 18,
    borderRadius: 18,
    backgroundColor: '#1f2937',
  },
  heroAvatar: {
    width: 54,
    height: 54,
    borderRadius: 27,
    backgroundColor: '#FEDF06',
    alignItems: 'center',
    justifyContent: 'center',
    marginRight: 14,
  },
  heroAvatarText: { fontSize: 22, fontWeight: '800', color: '#000' },
  heroHi: { fontSize: 13, color: '#cbd5e1' },
  heroName: { fontSize: 21, fontWeight: '800', color: '#fff', marginTop: 1 },
  heroMeta: { fontSize: 12, color: '#94a3b8', marginTop: 3 },

  linkCard: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#fff',
    marginHorizontal: 14,
    marginTop: 12,
    padding: 16,
    borderRadius: 14,
    shadowColor: '#000',
    shadowOpacity: 0.05,
    shadowRadius: 10,
    shadowOffset: { width: 0, height: 2 },
    elevation: 2,
  },
  linkCardTitle: { fontSize: 15, fontWeight: '700', color: '#0f172a' },
  linkCardSub: { fontSize: 12, color: '#64748b', marginTop: 3 },
  statusBadge: {
    alignSelf: 'flex-start',
    marginTop: 8,
    paddingHorizontal: 10,
    paddingVertical: 4,
    borderRadius: 6,
  },
  statusBadgeText: { fontSize: 12, fontWeight: '700' },
  chevron: { fontSize: 26, color: '#cbd5e1', fontWeight: '700', marginLeft: 8 },
  msgIcon: {
    width: 42,
    height: 42,
    borderRadius: 21,
    backgroundColor: '#eff6ff',
    alignItems: 'center',
    justifyContent: 'center',
    marginRight: 12,
  },
  msgIconText: { fontSize: 20, color: '#3b82f6' },
  unreadBadge: {
    minWidth: 22,
    height: 22,
    borderRadius: 11,
    backgroundColor: '#ef4444',
    paddingHorizontal: 6,
    alignItems: 'center',
    justifyContent: 'center',
  },
  unreadBadgeText: { color: '#fff', fontSize: 12, fontWeight: '700' },

  sectionLabel: {
    fontSize: 13,
    fontWeight: '700',
    textTransform: 'uppercase',
    letterSpacing: 0.5,
    color: '#64748b',
    marginHorizontal: 18,
    marginTop: 18,
    marginBottom: 8,
  },
  svcGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    paddingHorizontal: 10,
  },
  svcCard: {
    width: '46%',
    margin: '2%',
    minHeight: 92,
    borderRadius: 16,
    paddingVertical: 14,
    paddingHorizontal: 14,
    justifyContent: 'space-between',
    overflow: 'hidden',
    shadowColor: '#000',
    shadowOpacity: 0.12,
    shadowRadius: 8,
    shadowOffset: { width: 0, height: 3 },
    elevation: 3,
  },
  svcName: { fontSize: 13.5, fontWeight: '800', color: '#fff', lineHeight: 18 },
  svcFooter: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    marginTop: 10,
  },
  svcCount: {
    minWidth: 26,
    height: 26,
    borderRadius: 13,
    paddingHorizontal: 8,
    alignItems: 'center',
    justifyContent: 'center',
    backgroundColor: 'rgba(255,255,255,0.28)',
  },
  svcCountText: { fontSize: 12, fontWeight: '800', color: '#fff' },
  svcArrow: { fontSize: 22, color: 'rgba(255,255,255,0.85)', fontWeight: '700' },

  popup: {
    position: 'absolute',
    right: 12,
    width: 270,
    backgroundColor: '#fff',
    borderRadius: 16,
    paddingBottom: 8,
    shadowColor: '#000',
    shadowOpacity: 0.18,
    shadowRadius: 16,
    shadowOffset: { width: 0, height: 6 },
    elevation: 10,
    overflow: 'hidden',
  },
  popupHeader: { flexDirection: 'row', alignItems: 'center', padding: 18, backgroundColor: '#1f2937' },
  popupAvatar: {
    width: 50,
    height: 50,
    borderRadius: 25,
    backgroundColor: '#fff',
    alignItems: 'center',
    justifyContent: 'center',
    marginRight: 12,
  },
  popupAvatarText: { fontSize: 20, fontWeight: '800', color: '#000' },
  popupHeaderText: { flex: 1 },
  popupName: { fontSize: 16, fontWeight: '800', color: '#fff' },
  popupEmail: { fontSize: 12, color: '#cbd5e1', marginTop: 3 },
  popupDivider: { height: 1, backgroundColor: '#eef2f7' },
  popupRow: { flexDirection: 'row', alignItems: 'center', paddingHorizontal: 16, paddingVertical: 11 },
  popupRowLabel: { width: 64, fontSize: 12, color: '#94a3b8', fontWeight: '600' },
  popupRowValue: { flex: 1, fontSize: 13, color: '#0f172a', fontWeight: '600', textAlign: 'right' },
  logoutBtn: {
    marginHorizontal: 12,
    marginTop: 6,
    paddingVertical: 11,
    borderRadius: 10,
    backgroundColor: '#ef4444',
    alignItems: 'center',
  },
  logoutBtnText: { color: '#fff', fontSize: 14, fontWeight: '700' },
});
