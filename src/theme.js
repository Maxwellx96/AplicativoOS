// theme.js — Identidade visual Inforlicit
export const colors = {
  primary:      '#0d3349',
  primaryMid:   '#0d5c63',
  primaryLight: '#e8f4f5',
  accent:       '#22c55e',
  accentDim:    '#16a34a',
  danger:       '#ef4444',
  warn:         '#f59e0b',
  warnBg:       '#fffbeb',
  warnTx:       '#92400e',
  successBg:    '#f0fdf4',
  successTx:    '#166534',
  surface:      '#ffffff',
  pageBg:       '#f0f4f8',
  border:       '#e2e8f0',
  borderMd:     '#cbd5e1',
  text1:        '#0f172a',
  text2:        '#475569',
  text3:        '#94a3b8',
  inputBg:      '#f8fafc',
};

export const radius = {
  sm: 6,
  md: 10,
  lg: 14,
  xl: 18,
};

export const shadow = {
  sm: {
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.05,
    shadowRadius: 2,
    elevation: 1,
  },
  md: {
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 3 },
    shadowOpacity: 0.08,
    shadowRadius: 6,
    elevation: 3,
  },
};

// Estilos de formulário reutilizados em Notebook, Computador, etc.
import { StyleSheet } from 'react-native';

export const formStyles = StyleSheet.create({
  carregando: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    backgroundColor: '#f0f4f8',
    gap: 12,
  },
  carregandoTexto: {
    fontSize: 14,
    color: '#475569',
    marginTop: 8,
  },
  scroll: { flex: 1, backgroundColor: '#f0f4f8' },
  container: { padding: 16, gap: 10, paddingBottom: 48 },

  label: {
    fontSize: 12,
    fontWeight: '600',
    color: '#475569',
    marginBottom: 5,
    textTransform: 'uppercase',
    letterSpacing: 0.4,
  },
  input: {
    backgroundColor: '#f8fafc',
    borderWidth: 1,
    borderColor: '#e2e8f0',
    borderRadius: 10,
    padding: 13,
    fontSize: 14,
    color: '#0f172a',
  },
  textarea: { minHeight: 90 },

  select: {
    backgroundColor: '#f8fafc',
    borderWidth: 1,
    borderColor: '#e2e8f0',
    borderRadius: 10,
    padding: 13,
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  selectDesabilitado: { backgroundColor: '#f1f5f9', opacity: 0.6 },
  selectTexto: { fontSize: 14, color: '#0f172a', fontWeight: '500' },
  selectPlaceholder: { fontSize: 14, color: '#94a3b8' },
  seta: { fontSize: 10, color: '#94a3b8' },

  dropdown: {
    backgroundColor: '#fff',
    borderWidth: 1,
    borderColor: '#e2e8f0',
    borderRadius: 10,
    marginTop: 4,
    overflow: 'hidden',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.08,
    shadowRadius: 8,
    elevation: 4,
  },
  dropdownItem: {
    padding: 13,
    borderBottomWidth: 0.5,
    borderBottomColor: '#f1f5f9',
  },
  dropdownTexto: { fontSize: 14, color: '#0f172a' },

  checkItem: {
    flexDirection: 'row',
    alignItems: 'center',
    padding: 13,
    borderRadius: 10,
    borderWidth: 1,
    borderColor: '#e2e8f0',
    backgroundColor: '#fff',
    gap: 10,
    marginBottom: 8,
  },
  checkItemMarcado: {
    borderColor: '#0d5c63',
    backgroundColor: '#e8f4f5',
  },
  checkbox: {
    width: 20,
    height: 20,
    borderRadius: 5,
    borderWidth: 1.5,
    borderColor: '#cbd5e1',
    alignItems: 'center',
    justifyContent: 'center',
    flexShrink: 0,
  },
  checkboxMarcado: {
    backgroundColor: '#0d5c63',
    borderColor: '#0d5c63',
  },
  check: { color: '#fff', fontSize: 12, fontWeight: 'bold' },
  checkTexto: { fontSize: 13, color: '#475569', flex: 1 },
  checkTextoMarcado: { color: '#0d3349', fontWeight: '500' },

  botaoEnviar: {
    backgroundColor: '#0d3349',
    padding: 17,
    borderRadius: 12,
    alignItems: 'center',
    marginTop: 8,
    shadowColor: '#0d3349',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.3,
    shadowRadius: 8,
    elevation: 4,
  },
  botaoEnviando: { backgroundColor: '#94a3b8', shadowOpacity: 0 },
  botaoEnviarTexto: { color: '#fff', fontSize: 16, fontWeight: '700', letterSpacing: 0.3 },
});
