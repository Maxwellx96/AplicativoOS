import { View, Text, TouchableOpacity, StyleSheet } from 'react-native';

export default function RadioGroup({ opcoes, selecionado, onChange }) {
  return (
    <View style={styles.container}>
      {opcoes.map((opcao) => {
        const marcado = selecionado === opcao;
        return (
          <TouchableOpacity
            key={opcao}
            style={[styles.item, marcado && styles.itemMarcado]}
            onPress={() => onChange(opcao)}
            activeOpacity={0.7}
          >
            <View style={[styles.radio, marcado && styles.radioMarcado]}>
              {marcado && <View style={styles.radioPonto} />}
            </View>
            <Text style={[styles.texto, marcado && styles.textoMarcado]}>{opcao}</Text>
          </TouchableOpacity>
        );
      })}
    </View>
  );
}

const styles = StyleSheet.create({
  container: { gap: 8 },
  item: {
    flexDirection: 'row',
    alignItems: 'center',
    padding: 12,
    borderRadius: 8,
    borderWidth: 1,
    borderColor: '#d1d5db',
    backgroundColor: '#fff',
    gap: 10,
  },
  itemMarcado: { borderColor: '#1e3a5f', backgroundColor: '#eaf0f8' },
  radio: {
    width: 20,
    height: 20,
    borderRadius: 10,
    borderWidth: 1.5,
    borderColor: '#9ca3af',
    alignItems: 'center',
    justifyContent: 'center',
  },
  radioMarcado: { borderColor: '#1e3a5f' },
  radioPonto: { width: 10, height: 10, borderRadius: 5, backgroundColor: '#1e3a5f' },
  texto: { fontSize: 14, color: '#374151' },
  textoMarcado: { color: '#1e3a5f', fontWeight: '500' },
});