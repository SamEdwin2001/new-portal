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
import { forgotPassword, resetPassword } from '../api/account';
import { useToast } from '../components/Toast';

export default function ForgotPasswordScreen() {
  const navigation = useNavigation<any>();
  const toast = useToast();
  const [step, setStep] = useState<'request' | 'reset'>('request');
  const [login, setLogin] = useState('');
  const [otp, setOtp] = useState('');
  const [password, setPassword] = useState('');
  const [confirm, setConfirm] = useState('');
  const [loading, setLoading] = useState(false);
  const [errorMessage, setErrorMessage] = useState<string | null>(null);
  const [info, setInfo] = useState<string | null>(null);

  const requestOtp = async () => {
    if (!login.trim()) {
      setErrorMessage('Enter your email or phone.');
      return;
    }
    setLoading(true);
    setErrorMessage(null);
    try {
      const res = await forgotPassword(login.trim());
      setInfo(res.message);
      setStep('reset');
    } catch (err: any) {
      setErrorMessage(
        err?.response?.data?.message || `Network error: ${err?.message || 'unknown'}`,
      );
    } finally {
      setLoading(false);
    }
  };

  const submitReset = async () => {
    if (!otp.trim() || !password) {
      setErrorMessage('Enter the OTP and your new password.');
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
      await resetPassword(login.trim(), otp.trim(), password);
      toast.show({
        type: 'success',
        title: 'Password reset',
        message: 'Your password has been changed. Please log in.',
      });
      navigation.navigate('Login');
    } catch (err: any) {
      setErrorMessage(
        err?.response?.data?.message || `Network error: ${err?.message || 'unknown'}`,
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
            <Text style={styles.title}>Reset password</Text>
            <Text style={styles.subtitle}>
              {step === 'request'
                ? 'Enter your email or phone to receive an OTP'
                : 'Enter the OTP and choose a new password'}
            </Text>

            {errorMessage ? (
              <View style={styles.alert}>
                <Text style={styles.alertText}>{errorMessage}</Text>
              </View>
            ) : null}
            {step === 'reset' && info ? (
              <View style={styles.infoBox}>
                <Text style={styles.infoText}>{info}</Text>
              </View>
            ) : null}

            {step === 'request' ? (
              <>
                <Text style={styles.label}>Email or Phone</Text>
                <TextInput
                  style={styles.input}
                  placeholder="Enter your email or phone"
                  placeholderTextColor="#9aa0a6"
                  autoCapitalize="none"
                  autoCorrect={false}
                  value={login}
                  onChangeText={setLogin}
                  editable={!loading}
                />
                <TouchableOpacity
                  style={[styles.button, loading && styles.buttonDisabled]}
                  onPress={requestOtp}
                  disabled={loading}
                  activeOpacity={0.85}
                >
                  {loading ? (
                    <ActivityIndicator color="#000" />
                  ) : (
                    <Text style={styles.buttonText}>Send OTP</Text>
                  )}
                </TouchableOpacity>
              </>
            ) : (
              <>
                <Text style={styles.label}>OTP Code</Text>
                <TextInput
                  style={styles.input}
                  placeholder="6-digit code"
                  placeholderTextColor="#9aa0a6"
                  keyboardType="number-pad"
                  maxLength={6}
                  value={otp}
                  onChangeText={setOtp}
                  editable={!loading}
                />

                <Text style={styles.label}>New Password</Text>
                <TextInput
                  style={styles.input}
                  placeholder="At least 8 characters"
                  placeholderTextColor="#9aa0a6"
                  secureTextEntry
                  value={password}
                  onChangeText={setPassword}
                  editable={!loading}
                />

                <Text style={styles.label}>Confirm Password</Text>
                <TextInput
                  style={styles.input}
                  placeholder="Re-enter new password"
                  placeholderTextColor="#9aa0a6"
                  secureTextEntry
                  value={confirm}
                  onChangeText={setConfirm}
                  editable={!loading}
                />

                <TouchableOpacity
                  style={[styles.button, loading && styles.buttonDisabled]}
                  onPress={submitReset}
                  disabled={loading}
                  activeOpacity={0.85}
                >
                  {loading ? (
                    <ActivityIndicator color="#000" />
                  ) : (
                    <Text style={styles.buttonText}>Reset Password</Text>
                  )}
                </TouchableOpacity>

                <TouchableOpacity onPress={requestOtp} disabled={loading} style={styles.resend}>
                  <Text style={styles.resendText}>Resend OTP</Text>
                </TouchableOpacity>
              </>
            )}

            <View style={styles.footer}>
              <Text style={styles.linkBold} onPress={() => navigation.navigate('Login')}>
                Back to Log In
              </Text>
            </View>
          </View>
        </ScrollView>
      </KeyboardAvoidingView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safeArea: { flex: 1, backgroundColor: '#f7f9fc' },
  topAccent: {
    position: 'absolute',
    top: 0,
    left: 0,
    right: 0,
    height: 210,
    backgroundColor: '#FEDF06',
    borderBottomLeftRadius: 40,
    borderBottomRightRadius: 40,
  },
  scrollContent: { flexGrow: 1, justifyContent: 'center', paddingHorizontal: 22, paddingVertical: 40 },
  logo: { width: 160, height: 50, alignSelf: 'center', marginBottom: 14 },
  card: {
    backgroundColor: '#ffffff',
    borderRadius: 22,
    padding: 26,
    shadowColor: '#0f172a',
    shadowOpacity: 0.1,
    shadowRadius: 24,
    shadowOffset: { width: 0, height: 10 },
    elevation: 6,
  },
  title: { fontSize: 22, fontWeight: '800', color: '#0f172a', textAlign: 'center' },
  subtitle: { fontSize: 13, color: '#64748b', textAlign: 'center', marginTop: 5, marginBottom: 20 },
  alert: {
    backgroundColor: '#fde7e9',
    borderColor: '#f5c2c7',
    borderWidth: 1,
    borderRadius: 10,
    padding: 12,
    marginBottom: 14,
  },
  alertText: { color: '#842029', fontSize: 13 },
  infoBox: {
    backgroundColor: '#e7f5ee',
    borderColor: '#bfe3cf',
    borderWidth: 1,
    borderRadius: 10,
    padding: 12,
    marginBottom: 14,
  },
  infoText: { color: '#0f5132', fontSize: 13 },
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
  resend: { alignItems: 'center', marginTop: 14 },
  resendText: { color: '#64748b', fontSize: 13, fontWeight: '600' },
  footer: { marginTop: 18, alignItems: 'center' },
  linkBold: { color: '#0f172a', fontWeight: '700', fontSize: 13 },
});
