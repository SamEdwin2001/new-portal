import { api } from './client';

export async function forgotPassword(
  login: string,
): Promise<{ message: string; channel: string }> {
  const res = await api.post('/api/forgot-password', { login });
  return res.data;
}

export async function resetPassword(
  login: string,
  otp: string,
  password: string,
): Promise<{ message: string }> {
  const res = await api.post('/api/reset-password', { login, otp, password });
  return res.data;
}
