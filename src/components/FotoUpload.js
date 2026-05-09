import { View, Text, TouchableOpacity, Image, StyleSheet, Alert } from 'react-native';
import * as ImagePicker from 'expo-image-picker';

export default function FotoUpload({ fotos, onChange }) {
  const abrirCamera = async () => {
    const { status } = await ImagePicker.requestCameraPermissionsAsync();
    if (status !== 'granted') {
      Alert.alert('Permissão necessária', 'Permita o acesso à câmera nas configurações.');
      return;
    }
    const result = await ImagePicker.launchCameraAsync({
      mediaTypes: ImagePicker.MediaTypeOptions.Images,
      quality: 0.7,
    });
    if (!result.canceled) {
      onChange([...fotos, result.assets[0].uri]);
    }
  };

  const abrirGaleria = async () => {
    const { status } = await ImagePicker.requestMediaLibraryPermissionsAsync();
    if (status !== 'granted') {
      Alert.alert('Permissão necessária', 'Permita o acesso à galeria nas configurações.');
      return;
    }
    const result = await ImagePicker.launchImageLibraryAsync({
      mediaTypes: ImagePicker.MediaTypeOptions.Images,
      quality: 0.7,
    });
    if (!result.canceled) {
      onChange([...fotos, result.assets[0].uri]);
    }
  };

  const removerFoto = (index) => {
    onChange(fotos.filter((_, i) => i !== index));
  };

  return (
    <View style={styles.container}>
      <View style={styles.botoes}>
        <TouchableOpacity style={styles.botao} onPress={abrirCamera}>
          <Text style={styles.botaoIcone}>📷</Text>
          <Text style={styles.botaoTexto}>Câmera</Text>
        </TouchableOpacity>
        <TouchableOpacity style={styles.botao} onPress={abrirGaleria}>
          <Text style={styles.botaoIcone}>🖼️</Text>
          <Text style={styles.botaoTexto}>Galeria</Text>
        </TouchableOpacity>
      </View>

      {fotos.length > 0 && (
        <View style={styles.previews}>
          {fotos.map((uri, index) => (
            <View key={index} style={styles.previewContainer}>
              <Image source={{ uri }} style={styles.preview} />
              <TouchableOpacity
                style={styles.remover}
                onPress={() => removerFoto(index)}
              >
                <Text style={styles.removerTexto}>✕</Text>
              </TouchableOpacity>
            </View>
          ))}
        </View>
      )}
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    gap: 12,
  },
  botoes: {
    flexDirection: 'row',
    gap: 10,
  },
  botao: {
    flex: 1,
    borderWidth: 1.5,
    borderColor: '#d1d5db',
    borderStyle: 'dashed',
    borderRadius: 8,
    padding: 14,
    alignItems: 'center',
    gap: 4,
    backgroundColor: '#fff',
  },
  botaoIcone: {
    fontSize: 24,
  },
  botaoTexto: {
    fontSize: 13,
    color: '#6b7280',
  },
  previews: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
  },
  previewContainer: {
    position: 'relative',
  },
  preview: {
    width: 80,
    height: 80,
    borderRadius: 8,
  },
  remover: {
    position: 'absolute',
    top: -6,
    right: -6,
    backgroundColor: '#ef4444',
    borderRadius: 10,
    width: 20,
    height: 20,
    alignItems: 'center',
    justifyContent: 'center',
  },
  removerTexto: {
    color: '#fff',
    fontSize: 10,
    fontWeight: 'bold',
  },
});