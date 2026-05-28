import axios from 'axios';
import AsyncStorage from '@react-native-async-storage/async-storage';

// Dev (Metro/USB) uses the local server; a release build uses the live site.
export const API_BASE_URL = __DEV__
  ? 'http://localhost:8000'
  : 'https://thevatconsultant.com/newportal';

export const api = axios.create({
  baseURL: API_BASE_URL,
  headers: { Accept: 'application/json' },
  timeout: 15000,
});

api.interceptors.request.use(async config => {
  const token = await AsyncStorage.getItem('auth_token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});
