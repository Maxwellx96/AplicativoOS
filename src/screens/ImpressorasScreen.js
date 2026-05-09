import { useLayoutEffect } from 'react';
import { TouchableOpacity, Text } from 'react-native';
import FormOS from '../components/FormOS';
import { colors } from '../theme';

export default function ImpressorasScreen({ navigation }) {
  useLayoutEffect(() => {
    navigation.setOptions({
      title: 'Impressoras',
      headerStyle: { backgroundColor: colors.primary },
      headerTintColor: '#fff',
      headerTitleStyle: { fontWeight: '600' },
      headerRight: () => (
        <TouchableOpacity onPress={() => navigation.navigate('Config')} style={{ marginRight: 16 }}>
          <Text style={{ fontSize: 20 }}>⚙️</Text>
        </TouchableOpacity>
      ),
    });
  }, [navigation]);

  return <FormOS categoria="Impressoras" />;
}