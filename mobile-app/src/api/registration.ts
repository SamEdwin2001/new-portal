import { api } from './client';

export type RegistrationModule =
  | 'vat'
  | 'corporate_tax'
  | 'custom'
  | 'goaml'
  | 'vat_return'
  | 'ct_return'
  | 'audit'
  | 'bk_backlog'
  | 'bk_services'
  | 'bk_vatfiling'
  | 'bk_ctfiling'
  | 'bs_new_country'
  | 'bs_uae_resident'
  | 'trade_license_renewal'
  | 'bank_mainland'
  | 'bank_freezone'
  | 'visa_application';

export type RegistrationFile = {
  path: string;
  url: string;
  name: string;
};

export type RegistrationDoc = {
  key: string;
  label: string;
  status: 'completed' | 'pending';
  text: string;
  files: RegistrationFile[];
};

export type RegistrationIndex = {
  module: RegistrationModule;
  title: string;
  updated_at: string | null;
  documents: RegistrationDoc[];
};

export type RegistrationDocDetail = {
  module: RegistrationModule;
  doc: string;
  label: string;
  text: string;
  files: RegistrationFile[];
  updated_at: string | null;
};

export async function fetchRegistration(module: RegistrationModule): Promise<RegistrationIndex> {
  const res = await api.get(`/api/client/registration/${module}`);
  return res.data;
}

export async function fetchRegistrationDoc(
  module: RegistrationModule,
  doc: string,
): Promise<RegistrationDocDetail> {
  const res = await api.get(`/api/client/registration/${module}/${doc}`);
  return res.data;
}

export type UploadFile = {
  uri: string;
  name: string;
  type: string;
};

export async function saveRegistrationDoc(
  module: RegistrationModule,
  doc: string,
  payload: { text?: string; files?: UploadFile[]; replace?: boolean },
): Promise<RegistrationDocDetail> {
  const form = new FormData();
  if (payload.text !== undefined && payload.text.length > 0) {
    form.append('text_field_value', payload.text);
  }
  if (payload.replace) {
    form.append('replace_file', '1');
  }
  if (payload.files) {
    payload.files.forEach(f => {
      form.append('files[]', {
        uri: f.uri,
        name: f.name,
        type: f.type,
      } as any);
    });
  }
  const res = await api.post(`/api/client/registration/${module}/${doc}`, form, {
    headers: { 'Content-Type': 'multipart/form-data' },
    timeout: 60000,
  });
  return res.data;
}
