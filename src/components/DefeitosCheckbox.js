import { View, Text, TouchableOpacity, StyleSheet } from 'react-native';

export default function DefeitosCheckbox({ defeitos, selecionados, onChange }) {
  const toggle = (defeito) => {
    if (selecionados.includes(defeito)) {
      onChange(selecionados.filter((d) => d !== defeito));
    } else {
      onChange([...selecionados, defeito]);
    }
  };

  return (
    <View style={styles.container}>
      {defeitos.map((defeito) => {
        const marcado = selecionados.includes(defeito);
        return (
          <TouchableOpacity
            key={defeito}
            style={[styles.item, marcado && styles.itemMarcado]}
            onPress={() => toggle(defeito)}
            activeOpacity={0.7}
          >
            <View style={[styles.checkbox, marcado && styles.checkboxMarcado]}>
              {marcado && <Text style={styles.check}>✓</Text>}
            </View>
            <Text style={[styles.texto, marcado && styles.textoMarcado]}>
              {defeito}
            </Text>
          </TouchableOpacity>
        );
      })}
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    gap: 8,
  },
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
  itemMarcado: {
    borderColor: '#1e3a5f',
    backgroundColor: '#eaf0f8',
  },
  checkbox: {
    width: 20,
    height: 20,
    borderRadius: 4,
    borderWidth: 1.5,
    borderColor: '#9ca3af',
    alignItems: 'center',
    justifyContent: 'center',
  },
  checkboxMarcado: {
    backgroundColor: '#1e3a5f',
    borderColor: '#1e3a5f',
  },
  check: {
    color: '#fff',
    fontSize: 13,
    fontWeight: 'bold',
  },
  texto: {
    fontSize: 14,
    color: '#374151',
  },
  textoMarcado: {
    color: '#1e3a5f',
    fontWeight: '500',
  },
});