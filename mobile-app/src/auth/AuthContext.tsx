import React, { createContext, useContext, useEffect, useState } from 'react';
import AsyncStorage from '@react-native-async-storage/async-storage';
import { api } from '../api/client';

export type AuthUser = {
  id: number;
  name?: string | null;
  email?: string | null;
};

type SignUpPayload = {
  name: string;
  email: string;
  phone: string;
  password: string;
};

type AuthContextValue = {
  loading: boolean;
  user: AuthUser | null;
  role: string | null;
  signIn: (email: string, password: string) => Promise<void>;
  signUp: (payload: SignUpPayload) => Promise<void>;
  signOut: () => Promise<void>;
};

const AuthContext = createContext<AuthContextValue | undefined>(undefined);

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const [loading, setLoading] = useState(true);
  const [user, setUser] = useState<AuthUser | null>(null);
  const [role, setRole] = useState<string | null>(null);

  useEffect(() => {
    (async () => {
      try {
        const token = await AsyncStorage.getItem('auth_token');
        const savedRole = await AsyncStorage.getItem('auth_role');
        if (token) {
          const res = await api.get('/api/me');
          setUser(res.data);
          setRole(savedRole);
        }
      } catch {
        await AsyncStorage.removeItem('auth_token');
        await AsyncStorage.removeItem('auth_role');
      } finally {
        setLoading(false);
      }
    })();
  }, []);

  const signIn = async (email: string, password: string) => {
    const res = await api.post('/api/login', { email, password });
    const { token, role: r, user: u } = res.data;
    await AsyncStorage.setItem('auth_token', token);
    await AsyncStorage.setItem('auth_role', r);
    setUser(u);
    setRole(r);
  };

  const signUp = async (payload: SignUpPayload) => {
    const res = await api.post('/api/register', payload);
    const { token, role: r, user: u } = res.data;
    await AsyncStorage.setItem('auth_token', token);
    await AsyncStorage.setItem('auth_role', r);
    setUser(u);
    setRole(r);
  };

  const signOut = async () => {
    try {
      await api.post('/api/logout');
    } catch {
      // ignore
    }
    await AsyncStorage.removeItem('auth_token');
    await AsyncStorage.removeItem('auth_role');
    setUser(null);
    setRole(null);
  };

  return (
    <AuthContext.Provider value={{ loading, user, role, signIn, signUp, signOut }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  const ctx = useContext(AuthContext);
  if (!ctx) {
    throw new Error('useAuth must be used inside AuthProvider');
  }
  return ctx;
}
