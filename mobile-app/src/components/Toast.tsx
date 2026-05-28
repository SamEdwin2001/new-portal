import React, {
  createContext,
  useCallback,
  useContext,
  useEffect,
  useRef,
  useState,
} from 'react';
import {
  Animated,
  Easing,
  Modal,
  Pressable,
  StyleSheet,
  Text,
  TouchableOpacity,
  View,
} from 'react-native';

type ToastType = 'success' | 'error' | 'info';

type ShowOptions = {
  type?: ToastType;
  title?: string;
  message?: string;
  autoDismissMs?: number;
  buttonLabel?: string;
};

type ToastContextValue = {
  show: (opts: ShowOptions) => void;
  hide: () => void;
};

const ToastContext = createContext<ToastContextValue | undefined>(undefined);

export function ToastProvider({ children }: { children: React.ReactNode }) {
  const [visible, setVisible] = useState(false);
  const [opts, setOpts] = useState<Required<Omit<ShowOptions, 'autoDismissMs'>> & { autoDismissMs?: number }>({
    type: 'success',
    title: 'Success',
    message: '',
    buttonLabel: 'Done',
  });

  const scale = useRef(new Animated.Value(0.8)).current;
  const opacity = useRef(new Animated.Value(0)).current;
  const dismissTimer = useRef<ReturnType<typeof setTimeout> | null>(null);

  const hide = useCallback(() => {
    Animated.parallel([
      Animated.timing(opacity, { toValue: 0, duration: 160, useNativeDriver: true }),
      Animated.timing(scale, { toValue: 0.9, duration: 160, useNativeDriver: true }),
    ]).start(() => setVisible(false));
    if (dismissTimer.current) {
      clearTimeout(dismissTimer.current);
      dismissTimer.current = null;
    }
  }, [opacity, scale]);

  const show = useCallback(
    (next: ShowOptions) => {
      setOpts({
        type: next.type ?? 'success',
        title: next.title ?? (next.type === 'error' ? 'Something went wrong' : 'Success'),
        message: next.message ?? '',
        buttonLabel: next.buttonLabel ?? 'Done',
        autoDismissMs: next.autoDismissMs,
      });
      setVisible(true);
      scale.setValue(0.85);
      opacity.setValue(0);
      Animated.parallel([
        Animated.timing(opacity, { toValue: 1, duration: 180, useNativeDriver: true }),
        Animated.spring(scale, { toValue: 1, friction: 7, tension: 90, useNativeDriver: true }),
      ]).start();

      if (next.autoDismissMs && next.autoDismissMs > 0) {
        if (dismissTimer.current) clearTimeout(dismissTimer.current);
        dismissTimer.current = setTimeout(hide, next.autoDismissMs);
      }
    },
    [hide, opacity, scale],
  );

  useEffect(() => () => {
    if (dismissTimer.current) clearTimeout(dismissTimer.current);
  }, []);

  const isError = opts.type === 'error';
  const isInfo = opts.type === 'info';
  const iconBg = isError ? '#fee2e2' : isInfo ? '#dbeafe' : '#dcfce7';
  const iconColor = isError ? '#b91c1c' : isInfo ? '#1d4ed8' : '#15803d';
  const iconChar = isError ? '✕' : isInfo ? 'i' : '✓';

  return (
    <ToastContext.Provider value={{ show, hide }}>
      {children}
      <Modal visible={visible} transparent animationType="none" onRequestClose={hide}>
        <Animated.View style={[styles.backdrop, { opacity }]}>
          <Pressable style={StyleSheet.absoluteFill} onPress={hide} />
        </Animated.View>
        <View pointerEvents="box-none" style={styles.centerWrap}>
          <Animated.View
            style={[
              styles.card,
              { opacity, transform: [{ scale }] },
            ]}
          >
            <View style={[styles.iconWrap, { backgroundColor: iconBg }]}>
              <Text style={[styles.iconText, { color: iconColor }]}>{iconChar}</Text>
            </View>
            <Text style={styles.title}>{opts.title}</Text>
            {opts.message ? <Text style={styles.message}>{opts.message}</Text> : null}
            <TouchableOpacity
              style={[
                styles.button,
                isError && styles.buttonError,
                isInfo && styles.buttonInfo,
              ]}
              onPress={hide}
              activeOpacity={0.85}
            >
              <Text
                style={[
                  styles.buttonText,
                  (isError || isInfo) && styles.buttonTextLight,
                ]}
              >
                {opts.buttonLabel}
              </Text>
            </TouchableOpacity>
          </Animated.View>
        </View>
      </Modal>
    </ToastContext.Provider>
  );
}

export function useToast() {
  const ctx = useContext(ToastContext);
  if (!ctx) {
    throw new Error('useToast must be used inside ToastProvider');
  }
  return ctx;
}

const styles = StyleSheet.create({
  backdrop: { ...StyleSheet.absoluteFillObject, backgroundColor: 'rgba(15,23,42,0.45)' },
  centerWrap: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    paddingHorizontal: 28,
  },
  card: {
    width: '100%',
    maxWidth: 360,
    backgroundColor: '#ffffff',
    borderRadius: 18,
    paddingTop: 28,
    paddingBottom: 22,
    paddingHorizontal: 22,
    alignItems: 'center',
    shadowColor: '#000',
    shadowOpacity: 0.18,
    shadowRadius: 24,
    shadowOffset: { width: 0, height: 8 },
    elevation: 12,
  },
  iconWrap: {
    width: 64,
    height: 64,
    borderRadius: 32,
    justifyContent: 'center',
    alignItems: 'center',
    marginBottom: 14,
  },
  iconText: { fontSize: 32, fontWeight: '900' },
  title: {
    fontSize: 18,
    fontWeight: '800',
    color: '#0f172a',
    textAlign: 'center',
    marginBottom: 6,
  },
  message: {
    fontSize: 13,
    color: '#475569',
    textAlign: 'center',
    lineHeight: 19,
    marginBottom: 18,
  },
  button: {
    alignSelf: 'stretch',
    backgroundColor: '#FEDF06',
    borderRadius: 10,
    paddingVertical: 13,
    alignItems: 'center',
    justifyContent: 'center',
  },
  buttonError: { backgroundColor: '#dc2626' },
  buttonInfo: { backgroundColor: '#2563eb' },
  buttonText: { color: '#000', fontWeight: '800', fontSize: 14, letterSpacing: 0.3 },
  buttonTextLight: { color: '#fff' },
});
