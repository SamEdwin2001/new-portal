import React, { useState } from 'react';
import {
  ActivityIndicator,
  Image,
  KeyboardAvoidingView,
  Platform,
  ScrollView,
  StyleSheet,
  Text,
  TextInput,
  TouchableOpacity,
  View,
} from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';
import { useNavigation } from '@react-navigation/native';
import Icon from 'react-native-vector-icons/Feather';
import { useAuth } from '../auth/AuthContext';

export default function SignUpScreen() {
  const navigation = useNavigation<any>();
  const { signUp } = useAuth();
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [phone, setPhone] = useState('');
  const [password, setPassword] = useState('');
  const [confirm, setConfirm] = useState('');
  const [loading, setLoading] = useState(false);
  const [errorMessage, setErrorMessage] = useState<string | null>(null);

  const handleSignUp = async () => {
    if (!name.trim() || !email.trim() || !phone.trim() || !password) {
      setErrorMessage('Please fill in all fields.');
      return;
    }
    if (password.length < 8) {
      setErrorMessage('Password must be at least 8 characters.');
      return;
    }
    if (password !== confirm) {
      setErrorMessage('Passwords do not match.');
      return;
    }
    setLoading(true);
    setErrorMessage(null);
    try {
      await signUp({ name: name.trim(), email: email.trim(), phone: phone.trim(), password });
      // On success, AuthContext sets the user and the app navigates automatically.
    } catch (err: any) {
      const errors = err?.response?.data?.errors;
      const firstError = errors ? (Object.values(errors)[0] as string[])?.[0] : null;
      setErrorMessage(
        firstError || err?.response?.data?.message || `Network error: ${err?.message || 'unknown'}`,
      );
    } finally {
      setLoading(false);
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <View style={styles.topAccent} />
      <KeyboardAvoidingView
        style={{ flex: 1 }}
        behavior={Platform.OS === 'ios' ? 'padding' : undefined}
      >
        <ScrollView contentContainerStyle={styles.scrollContent} keyboardShouldPersistTaps="handled">
          <View style={styles.card}>
            <Image
              source={require('../assets/icons/logo.webp')}
              style={styles.logo}
              resizeMode="contain"
            />
            <Text style={styles.title}>Create account</Text>

            {errorMessage ? (
              <View style={styles.alert}>
                <Text style={styles.alertText}>{errorMessage}</Text>
              </View>
            ) : null}

            <Text style={styles.label}>Full Name</Text>
            <TextInput
              style={styles.input}
              placeholder="Enter your name"
              placeholderTextColor="#9aa0a6"
              value={name}
              onChangeText={setName}
              editable={!loading}
            />

            <Text style={styles.label}>Email</Text>
            <TextInput
              style={styles.input}
              placeholder="Enter your email"
              placeholderTextColor="#9aa0a6"
              autoCapitalize="none"
              autoCorrect={false}
              keyboardType="email-address"
              value={email}
              onChangeText={setEmail}
              editable={!loading}
            />

            <Text style={styles.label}>Phone</Text>
            <TextInput
              style={styles.input}
              placeholder="10-digit phone number"
              placeholderTextColor="#9aa0a6"
              keyboardType="number-pad"
              maxLength={10}
              value={phone}
              onChangeText={setPhone}
              editable={!loading}
            />

            <Text style={styles.label}>Password</Text>
            <PasswordInput
              placeholder="At least 8 characters"
              value={password}
              onChangeText={setPassword}
              editable={!loading}
            />

            <Text style={styles.label}>Confirm Password</Text>
            <PasswordInput
              placeholder="Re-enter password"
              value={confirm}
              onChangeText={setConfirm}
              editable={!loading}
            />

            <TouchableOpacity
              style={[styles.button, loading && styles.buttonDisabled]}
              onPress={handleSignUp}
              disabled={loading}
              activeOpacity={0.85}
            >
              {loading ? (
                <ActivityIndicator color="#000" />
              ) : (
                <Text style={styles.buttonText}>Sign Up</Text>
              )}
            </TouchableOpacity>

            <View style={styles.footer}>
              <Text style={styles.footerHint}>
                Already have an account?{' '}
                <Text style={styles.linkBold} onPress={() => navigation.navigate('Login')}>
                  Log In
                </Text>
              </Text>
            </View>
          </View>
        </ScrollView>
      </KeyboardAvoidingView>
    </SafeAreaView>
  );
}

function PasswordInput({
  value,
  onChangeText,
  placeholder,
  editable,
}: {
  value: string;
  onChangeText: (t: string) => void;
  placeholder: string;
  editable: boolean;
}) {
  const [show, setShow] = useState(false);
  return (
    <View style={styles.inputRow}>
      <TextInput
        style={styles.inputFlex}
        placeholder={placeholder}
        placeholderTextColor="#9aa0a6"
        secureTextEntry={!show}
        value={value}
        onChangeText={onChangeText}
        editable={editable}
      />
      <TouchableOpacity
        style={styles.eyeBtn}
        onPress={() => setShow(s => !s)}
        hitSlop={{ top: 8, bottom: 8, left: 8, right: 8 }}
      >
        <EyeIcon off={!show} />
      </TouchableOpacity>
    </View>
  );
}

function EyeIcon({ off }: { off: boolean }) {
  return <Icon name={off ? 'eye' : 'eye-off'} size={20} color="#64748b" />;
}

const styles = StyleSheet.create({
  safeArea: { flex: 1, backgroundColor: '#f7f9fc' },
  topAccent: {
    position: 'absolute',
    top: 0,
    left: 0,
    right: 0,
    height: 200,
    backgroundColor: '#FEDF06',
    borderBottomLeftRadius: 40,
    borderBottomRightRadius: 40,
  },
  scrollContent: { flexGrow: 1, justifyContent: 'center', paddingHorizontal: 22, paddingVertical: 36 },
  logo: { width: 150, height: 46, alignSelf: 'center', marginBottom: 12 },
  card: {
    backgroundColor: '#ffffff',
    borderRadius: 22,
    padding: 24,
    shadowColor: '#0f172a',
    shadowOpacity: 0.1,
    shadowRadius: 24,
    shadowOffset: { width: 0, height: 10 },
    elevation: 6,
  },
  title: { fontSize: 22, fontWeight: '800', color: '#0f172a', textAlign: 'center', marginBottom: 20 },
  alert: {
    backgroundColor: '#fde7e9',
    borderColor: '#f5c2c7',
    borderWidth: 1,
    borderRadius: 10,
    padding: 12,
    marginBottom: 14,
  },
  alertText: { color: '#842029', fontSize: 13 },
  label: { fontSize: 13, fontWeight: '600', color: '#334155', marginBottom: 6 },
  input: {
    borderWidth: 1,
    borderColor: '#e5e7eb',
    backgroundColor: '#f8fafc',
    borderRadius: 12,
    paddingHorizontal: 14,
    paddingVertical: Platform.OS === 'ios' ? 13 : 10,
    fontSize: 15,
    color: '#0f172a',
    marginBottom: 14,
  },
  inputRow: {
    flexDirection: 'row',
    alignItems: 'center',
    borderWidth: 1,
    borderColor: '#e5e7eb',
    backgroundColor: '#f8fafc',
    borderRadius: 12,
    marginBottom: 14,
    paddingRight: 4,
  },
  inputFlex: {
    flex: 1,
    paddingHorizontal: 14,
    paddingVertical: Platform.OS === 'ios' ? 13 : 10,
    fontSize: 15,
    color: '#0f172a',
  },
  eyeBtn: { width: 42, height: 42, alignItems: 'center', justifyContent: 'center' },
  button: {
    backgroundColor: '#FEDF06',
    borderRadius: 12,
    paddingVertical: 16,
    alignItems: 'center',
    justifyContent: 'center',
    marginTop: 4,
    shadowColor: '#FEDF06',
    shadowOpacity: 0.5,
    shadowRadius: 12,
    shadowOffset: { width: 0, height: 6 },
    elevation: 4,
  },
  buttonDisabled: { opacity: 0.7 },
  buttonText: { color: '#000', fontSize: 16, fontWeight: '800', letterSpacing: 0.3 },
  footer: { marginTop: 20, alignItems: 'center' },
  footerHint: { color: '#64748b', fontSize: 13 },
  linkBold: { color: '#0f172a', fontWeight: '700' },
});
