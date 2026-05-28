import { api } from './client';

export type CertificateFile = {
  path: string;
  url: string;
  name: string;
};

export type VatServiceStatus = {
  has_registration: boolean;
  status: string | null;
  certificates: CertificateFile[];
};

export async function fetchVatStatus(): Promise<VatServiceStatus> {
  const res = await api.get('/api/client/myservices/vat');
  return res.data;
}
