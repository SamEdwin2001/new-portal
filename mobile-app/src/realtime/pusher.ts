import { Pusher } from 'pusher-js';
import AsyncStorage from '@react-native-async-storage/async-storage';
import { API_BASE_URL } from '../api/client';

export const PUSHER_KEY = '968d175f0b1f0b3a5591';
export const PUSHER_CLUSTER = 'ap2';

export async function createPusher(): Promise<Pusher> {
  const token = await AsyncStorage.getItem('auth_token');

  return new Pusher(PUSHER_KEY, {
    cluster: PUSHER_CLUSTER,
    forceTLS: true,
    authEndpoint: `${API_BASE_URL}/api/broadcasting/auth`,
    auth: {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
      },
    },
  });
}
