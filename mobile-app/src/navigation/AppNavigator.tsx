import React, { useState } from 'react';
import { createNativeStackNavigator } from '@react-navigation/native-stack';
import DashboardScreen from '../screens/DashboardScreen';
import RegistrationListScreen from '../screens/RegistrationListScreen';
import RegistrationDetailScreen from '../screens/RegistrationDetailScreen';
import MyServicesVatStatusScreen from '../screens/MyServicesVatStatusScreen';
import MessengerContactsScreen from '../screens/MessengerContactsScreen';
import MessengerChatScreen from '../screens/MessengerChatScreen';
import Sidebar, { SidebarEntry } from './Sidebar';
import { RegistrationModule } from '../api/registration';

export type AppStackParamList = {
  Dashboard: undefined;
  VATRegistration: undefined;
  CorporateTaxRegistration: undefined;
  CustomRegistration: undefined;
  GoAMLRegistration: undefined;
  RegistrationDetail: { module: RegistrationModule; doc: string; label?: string };
  VATReturnFiling: undefined;
  CTReturnFiling: undefined;
  Audit: undefined;
  BusinessSetupNewCountry: undefined;
  BusinessSetupUAEResident: undefined;
  TradeLicenseRenewal: undefined;
  BankAccountMainland: undefined;
  BankAccountFreezone: undefined;
  VisaApplication: undefined;
  BookKeepingBacklog: undefined;
  BookKeepingServices: undefined;
  BookKeepingVATFiling: undefined;
  BookKeepingCTFiling: undefined;
  MyServicesVatStatus: undefined;
  Messenger: undefined;
  MessengerChat: { targetId: number; name: string; email: string };
};

const Stack = createNativeStackNavigator<AppStackParamList>();

const REGISTRATION_MODULES: Record<string, RegistrationModule> = {
  VATRegistration: 'vat',
  CorporateTaxRegistration: 'corporate_tax',
  CustomRegistration: 'custom',
  GoAMLRegistration: 'goaml',
  VATReturnFiling: 'vat_return',
  CTReturnFiling: 'ct_return',
  Audit: 'audit',
  BookKeepingBacklog: 'bk_backlog',
  BookKeepingServices: 'bk_services',
  BookKeepingVATFiling: 'bk_vatfiling',
  BookKeepingCTFiling: 'bk_ctfiling',
  BusinessSetupNewCountry: 'bs_new_country',
  BusinessSetupUAEResident: 'bs_uae_resident',
  TradeLicenseRenewal: 'trade_license_renewal',
  BankAccountMainland: 'bank_mainland',
  BankAccountFreezone: 'bank_freezone',
  VisaApplication: 'visa_application',
};

const ICONS = {
  dashboard: require('../assets/icons/dashboard.png'),
  registration: require('../assets/icons/registration.png'),
  cabinet: require('../assets/icons/cabinet.png'),
  audit: require('../assets/icons/audit.png'),
  tax: require('../assets/icons/tax.png'),
  bookkeeping: require('../assets/icons/bookkeeping.png'),
  gear: require('../assets/icons/gear.png'),
};

export const SIDEBAR_ENTRIES: SidebarEntry[] = [
  { kind: 'single', route: 'Dashboard', label: 'Dashboard', icon: ICONS.dashboard },
  {
    kind: 'group',
    group: {
      key: 'my_services',
      label: 'My Services',
      icon: ICONS.registration,
      items: [{ route: 'MyServicesVatStatus', label: 'VAT Registration' }],
    },
  },
  {
    kind: 'group',
    group: {
      key: 'registration',
      label: 'Registration',
      icon: ICONS.registration,
      items: [
        { route: 'VATRegistration', label: 'VAT Registration' },
        { route: 'CorporateTaxRegistration', label: 'Corporate Tax Registration' },
        { route: 'CustomRegistration', label: 'Custom Registration' },
        { route: 'GoAMLRegistration', label: 'GoAML Registration' },
      ],
    },
  },
  {
    kind: 'group',
    group: {
      key: 'vat_filing',
      label: 'VAT Filing',
      icon: ICONS.cabinet,
      items: [{ route: 'VATReturnFiling', label: 'VAT Return Filing' }],
    },
  },
  { kind: 'single', route: 'Audit', label: 'Audit', icon: ICONS.audit },
  {
    kind: 'group',
    group: {
      key: 'corporate_tax',
      label: 'Corporate Tax',
      icon: ICONS.tax,
      items: [{ route: 'CTReturnFiling', label: 'CT Return Filing' }],
    },
  },
  {
    kind: 'group',
    group: {
      key: 'book_keeping',
      label: 'Book-Keeping',
      icon: ICONS.bookkeeping,
      items: [
        { route: 'BookKeepingBacklog', label: 'Backlog' },
        { route: 'BookKeepingServices', label: 'Book Services' },
        { route: 'BookKeepingVATFiling', label: 'VAT Filing Book' },
        { route: 'BookKeepingCTFiling', label: 'CT Filing Book' },
      ],
    },
  },
  {
    kind: 'group',
    group: {
      key: 'business_setup',
      label: 'Business Setup',
      icon: ICONS.gear,
      items: [
        { route: 'BusinessSetupNewCountry', label: 'New to Country' },
        { route: 'BusinessSetupUAEResident', label: 'UAE Resident' },
        { route: 'TradeLicenseRenewal', label: 'Trade License Renewal' },
        { route: 'BankAccountMainland', label: 'Bank Account — Mainland' },
        { route: 'BankAccountFreezone', label: 'Bank Account — Freezone' },
        { route: 'VisaApplication', label: 'Visa Application' },
      ],
    },
  },
  { kind: 'single', route: 'Messenger', label: 'Messenger', icon: ICONS.cabinet },
];

export const SidebarContext = React.createContext<{
  open: () => void;
}>({ open: () => {} });

export default function AppNavigator() {
  const [sidebarVisible, setSidebarVisible] = useState(false);

  return (
    <SidebarContext.Provider value={{ open: () => setSidebarVisible(true) }}>
      <Stack.Navigator screenOptions={{ headerShown: false }}>
        <Stack.Screen name="Dashboard" component={DashboardScreen} />
        {Object.entries(REGISTRATION_MODULES).map(([routeName, module]) => (
          <Stack.Screen
            key={routeName}
            name={routeName as keyof AppStackParamList}
            component={RegistrationListScreen}
            initialParams={{ module }}
          />
        ))}
        <Stack.Screen
          name="RegistrationDetail"
          component={RegistrationDetailScreen}
        />
        <Stack.Screen
          name="MyServicesVatStatus"
          component={MyServicesVatStatusScreen}
        />
        <Stack.Screen name="Messenger" component={MessengerContactsScreen} />
        <Stack.Screen name="MessengerChat" component={MessengerChatScreen} />
      </Stack.Navigator>
      <Sidebar
        visible={sidebarVisible}
        onClose={() => setSidebarVisible(false)}
        entries={SIDEBAR_ENTRIES}
      />
    </SidebarContext.Provider>
  );
}
