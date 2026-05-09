import { NavigationContainer } from '@react-navigation/native';
import { createStackNavigator } from '@react-navigation/stack';
import { useColorScheme } from 'react-native';

import HomeScreen from './src/screens/HomeScreen';
import ImpressorasScreen from './src/screens/ImpressorasScreen';
import NotebookScreen from './src/screens/NotebookScreen';
import ComputadorScreen from './src/screens/ComputadorScreen';
import ConfigScreen from './src/screens/ConfigScreen';

const Stack = createStackNavigator();

export default function App() {
  return (
    <NavigationContainer>
      <Stack.Navigator
        initialRouteName="Home"
        screenOptions={{
          headerStyle: { backgroundColor: '#1e3a5f' },
          headerTintColor: '#fff',
          headerTitleStyle: { fontWeight: 'bold' },
        }}
      >
        <Stack.Screen
          name="Home"
          component={HomeScreen}
          options={{ title: 'Ordens de Serviço' }}
        />
        <Stack.Screen
          name="Impressoras"
          component={ImpressorasScreen}
          options={{ title: 'OS - Impressoras' }}
        />
        <Stack.Screen
          name="Notebook"
          component={NotebookScreen}
          options={{ title: 'OS - Notebook' }}
        />
        <Stack.Screen
          name="Computador"
          component={ComputadorScreen}
          options={{ title: 'OS - Computador' }}
        />
        <Stack.Screen
          name="Config"
          component={ConfigScreen}
          options={{ title: 'Configurações' }}
        />
      </Stack.Navigator>
    </NavigationContainer>
  );
}