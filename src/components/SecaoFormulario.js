import { View, Text, StyleSheet } from 'react-native';

export default function SecaoFormulario({ titulo, children }) {
  return (
    <View style={styles.container}>
      <Text style={styles.titulo}>{titulo}</Text>
      <View style={styles.conteudo}>{children}</View>
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    backgroundColor: '#fff',
    borderRadius: 10,
    borderWidth: 1,
    borderColor: '#e5e7eb',
    overflow: 'hidden',
  },
  titulo: {
    fontSize: 13,
    fontWeight: '700',
    color: '#fff',
    backgroundColor: '#1e3a5f',
    paddingHorizontal: 14,
    paddingVertical: 8,
  },
  conteudo: {
    padding: 14,
    gap: 10,
  },
});