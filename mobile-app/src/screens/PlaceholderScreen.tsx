import React, { useContext } from 'react';
import { StyleSheet, Text, TouchableOpacity, View } from 'react-native';
import { useNavigation } from '@react-navigation/native';
import { SidebarContext } from '../navigation/AppNavigator';

export default function PlaceholderScreen({ route }: any) {
  const title = route?.params?.title || route?.name || 'Module';
  const navigation = useNavigation<any>();
  const { open: openSidebar } = useContext(SidebarContext);
  return (
    <View style={styles.container}>
      <View style={styles.header}>
        <TouchableOpacity onPress={openSidebar} style={styles.menuBtn}>
          <Text style={styles.menuIcon}>☰</Text>
        </TouchableOpacity>
        <Text style={styles.headerTitle} numberOfLines={1}>
          {title}
        </Text>
        <TouchableOpacity onPress={() => navigation.goBack()}>
          <Text style={styles.back}>Back</Text>
        </TouchableOpacity>
      </View>
      <View style={styles.body}>
        <Text style={styles.title}>{title}</Text>
        <Text style={styles.subtitle}>Coming soon.</Text>
      </View>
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
  body: { flex: 1, justifyContent: 'center', alignItems: 'center', paddingHorizontal: 24 },
  title: { fontSize: 22, fontWeight: '800', color: '#0f172a', marginBottom: 6, textAlign: 'center' },
  subtitle: { color: '#64748b', fontSize: 14 },
});
