import React, { useEffect, useMemo, useRef, useState } from 'react';
import {
  Animated,
  Dimensions,
  Image,
  ImageSourcePropType,
  Modal,
  Pressable,
  ScrollView,
  StyleSheet,
  Text,
  TouchableOpacity,
  View,
} from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { navigate } from './ref';

export type SidebarLeaf = { route: string; label: string };
export type SidebarGroup = {
  key: string;
  label: string;
  icon: ImageSourcePropType;
  items: SidebarLeaf[];
};
export type SidebarEntry =
  | { kind: 'single'; route: string; label: string; icon: ImageSourcePropType }
  | { kind: 'group'; group: SidebarGroup };

type Props = {
  visible: boolean;
  onClose: () => void;
  entries: SidebarEntry[];
};

const SCREEN_WIDTH = Dimensions.get('window').width;
const SIDEBAR_WIDTH = Math.min(SCREEN_WIDTH * 0.82, 340);

export default function Sidebar({ visible, onClose, entries }: Props) {
  const translateX = useRef(new Animated.Value(-SIDEBAR_WIDTH)).current;
  const opacity = useRef(new Animated.Value(0)).current;

  const groupKeys = useMemo(
    () => entries.filter(e => e.kind === 'group').map(e => (e as any).group.key as string),
    [entries],
  );
  const [expanded, setExpanded] = useState<Record<string, boolean>>(() =>
    Object.fromEntries(groupKeys.map(k => [k, false])),
  );

  useEffect(() => {
    Animated.parallel([
      Animated.timing(translateX, {
        toValue: visible ? 0 : -SIDEBAR_WIDTH,
        duration: 240,
        useNativeDriver: true,
      }),
      Animated.timing(opacity, {
        toValue: visible ? 1 : 0,
        duration: 240,
        useNativeDriver: true,
      }),
    ]).start();
  }, [visible, translateX, opacity]);

  const handleNavigate = (route: string) => {
    onClose();
    setTimeout(() => navigate(route), 50);
  };

  const toggleGroup = (key: string) => {
    setExpanded(prev => ({ ...prev, [key]: !prev[key] }));
  };

  return (
    <Modal
      visible={visible}
      transparent
      animationType="none"
      onRequestClose={onClose}
    >
      <View style={styles.root}>
        <Animated.View style={[styles.backdrop, { opacity }]}>
          <Pressable style={StyleSheet.absoluteFill} onPress={onClose} />
        </Animated.View>
        <Animated.View
          style={[
            styles.sidebar,
            { width: SIDEBAR_WIDTH, transform: [{ translateX }] },
          ]}
        >
          <SafeAreaView style={{ flex: 1 }} edges={['top', 'bottom']}>
            <View style={styles.header}>
              <Image
                source={require('../assets/icons/logo.webp')}
                style={styles.logo}
              />
              <TouchableOpacity
                onPress={onClose}
                style={styles.closeBtn}
                hitSlop={{ top: 8, bottom: 8, left: 8, right: 8 }}
              >
                <Text style={styles.closeIcon}>✕</Text>
              </TouchableOpacity>
            </View>

            <ScrollView style={{ flex: 1 }} contentContainerStyle={styles.menu}>
              {entries.map(entry => {
                if (entry.kind === 'single') {
                  return (
                    <TouchableOpacity
                      key={`single-${entry.route}`}
                      style={styles.menuItem}
                      onPress={() => handleNavigate(entry.route)}
                      activeOpacity={0.7}
                    >
                      <Image source={entry.icon} style={styles.iconImage} />
                      <Text style={styles.menuItemText}>{entry.label}</Text>
                    </TouchableOpacity>
                  );
                }
                const isOpen = !!expanded[entry.group.key];
                return (
                  <View key={`group-${entry.group.key}`} style={styles.group}>
                    <TouchableOpacity
                      style={styles.groupHeader}
                      onPress={() => toggleGroup(entry.group.key)}
                      activeOpacity={0.7}
                    >
                      <Image source={entry.group.icon} style={styles.iconImage} />
                      <Text style={styles.groupHeaderText}>{entry.group.label}</Text>
                      <Text style={[styles.caret, isOpen && styles.caretOpen]}>›</Text>
                    </TouchableOpacity>
                    {isOpen ? (
                      <View style={styles.subList}>
                        {entry.group.items.map(leaf => (
                          <TouchableOpacity
                            key={leaf.route}
                            style={styles.subItem}
                            onPress={() => handleNavigate(leaf.route)}
                            activeOpacity={0.7}
                          >
                            <View style={styles.subBullet} />
                            <Text style={styles.subItemText}>{leaf.label}</Text>
                          </TouchableOpacity>
                        ))}
                      </View>
                    ) : null}
                  </View>
                );
              })}
            </ScrollView>
          </SafeAreaView>
        </Animated.View>
      </View>
    </Modal>
  );
}

const styles = StyleSheet.create({
  root: { flex: 1 },
  backdrop: { ...StyleSheet.absoluteFillObject, backgroundColor: 'rgba(0,0,0,0.4)' },
  sidebar: {
    position: 'absolute',
    top: 0,
    bottom: 0,
    left: 0,
    backgroundColor: '#fff',
    shadowColor: '#000',
    shadowOpacity: 0.15,
    shadowRadius: 12,
    shadowOffset: { width: 2, height: 0 },
    elevation: 8,
  },
  header: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 16,
    paddingVertical: 14,
    borderBottomWidth: 1,
    borderBottomColor: '#edf2f7',
  },
  logo: {
    width: 150,
    height: 46,
    resizeMode: 'contain',
  },
  menu: { paddingVertical: 8 },
  menuItem: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 16,
    paddingVertical: 11,
  },
  menuItemText: { fontSize: 14, color: '#0f172a', fontWeight: '600', flex: 1 },
  group: { marginBottom: 2 },
  groupHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 16,
    paddingVertical: 11,
  },
  groupHeaderText: { fontSize: 14, color: '#0f172a', fontWeight: '700', flex: 1 },
  iconImage: {
    width: 22,
    height: 22,
    marginRight: 14,
    resizeMode: 'contain',
  },
  closeBtn: {
    width: 32,
    height: 32,
    borderRadius: 16,
    backgroundColor: '#f1f5f9',
    justifyContent: 'center',
    alignItems: 'center',
    marginLeft: 8,
  },
  closeIcon: { fontSize: 14, color: '#475569', fontWeight: '700' },
  caret: {
    fontSize: 22,
    color: '#64748b',
    fontWeight: '700',
    transform: [{ rotate: '0deg' }],
  },
  caretOpen: { transform: [{ rotate: '90deg' }] },
  subList: {
    backgroundColor: '#fffbe6',
    paddingVertical: 4,
  },
  subItem: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 28,
    paddingVertical: 10,
  },
  subBullet: {
    width: 6,
    height: 6,
    borderRadius: 3,
    backgroundColor: '#FEDF06',
    marginRight: 12,
  },
  subItemText: { fontSize: 13, color: '#0f172a', fontWeight: '500' },
});
