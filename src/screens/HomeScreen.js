import { useLayoutEffect, useEffect, useState } from 'react';
import {
  View, Text, TouchableOpacity, StyleSheet,
  ActivityIndicator, Image, StatusBar,
} from 'react-native';
import { colors, shadow } from '../theme';

const BASE_URL = 'https://brown-beaver-120199.hostingersite.com/API_PAINEL';

const CATEGORIAS = [
  { nome: 'Impressoras', emoji: '🖨️', rota: 'Impressoras', cor: '#0d3349' },
  { nome: 'Notebook',    emoji: '💻', rota: 'Notebook',    cor: '#0d4f56' },
  { nome: 'Computador',  emoji: '🖥️', rota: 'Computador',  cor: '#0a3d42' },
];

export default function HomeScreen({ navigation }) {
  const [stats, setStats] = useState(null);
  const [carregando, setCarregando] = useState(true);

  useLayoutEffect(() => {
    navigation.setOptions({ headerShown: false });
  }, [navigation]);

  useEffect(() => { buscarStats(); }, []);

  useEffect(() => {
    const unsubscribe = navigation.addListener('focus', buscarStats);
    return unsubscribe;
  }, [navigation]);

  async function buscarStats() {
    try {
      const res = await fetch(`${BASE_URL}/repositories/stats.php`);
      const json = await res.json();
      if (json.sucesso) setStats(json.stats);
    } catch (e) {
      console.log('Erro stats:', e);
    } finally {
      setCarregando(false);
    }
  }

  return (
    <View style={styles.container}>
      <StatusBar barStyle="light-content" backgroundColor={colors.primary} />

      {/* Header */}
      <View style={styles.header}>
        <View style={styles.headerLeft}>
          <Image source={require('../../assets/logo-icon.png')} style={styles.logo} />
          <View>
            <Text style={styles.headerNome}>Inforlicit</Text>
            <Text style={styles.headerSub}>Assistência Técnica</Text>
          </View>
        </View>
        <TouchableOpacity
          style={styles.btnConfig}
          onPress={() => navigation.navigate('Config')}
        >
          <Text style={styles.btnConfigIcon}>⚙️</Text>
        </TouchableOpacity>
      </View>

      {/* Body */}
      <View style={styles.body}>
        <Text style={styles.titulo}>Nova Ordem de Serviço</Text>
        <Text style={styles.subtitulo}>Selecione a categoria do equipamento</Text>

        {/* Stats */}
        {carregando ? (
          <ActivityIndicator size="small" color={colors.primaryMid} style={{ marginVertical: 16 }} />
        ) : stats ? (
          <View style={styles.statsContainer}>
            {CATEGORIAS.map(cat => {
              const d = stats[cat.nome] || { abertas: 0, finalizadas: 0, total: 0 };
              return (
                <View key={cat.nome} style={styles.statCard}>
                  <View style={[styles.statAccent, { backgroundColor: cat.cor }]} />
                  <View style={styles.statContent}>
                    <Text style={styles.statNome}>{cat.emoji} {cat.nome}</Text>
                    <View style={styles.statRow}>
                      <View style={styles.statItem}>
                        <View style={[styles.statDot, { backgroundColor: colors.warn }]} />
                        <Text style={styles.statVal}>{d.abertas}</Text>
                        <Text style={styles.statLbl}>Abertas</Text>
                      </View>
                      <View style={styles.statDiv} />
                      <View style={styles.statItem}>
                        <View style={[styles.statDot, { backgroundColor: colors.accent }]} />
                        <Text style={styles.statVal}>{d.finalizadas}</Text>
                        <Text style={styles.statLbl}>Fechadas</Text>
                      </View>
                      <View style={styles.statDiv} />
                      <View style={styles.statItem}>
                        <View style={[styles.statDot, { backgroundColor: '#3b82f6' }]} />
                        <Text style={styles.statVal}>{d.total}</Text>
                        <Text style={styles.statLbl}>Total</Text>
                      </View>
                    </View>
                  </View>
                </View>
              );
            })}
          </View>
        ) : null}

        {/* Botões */}
        <Text style={styles.secaoTitulo}>Abrir OS</Text>
        <View style={styles.botoesContainer}>
          {CATEGORIAS.map(cat => (
            <TouchableOpacity
              key={cat.nome}
              style={[styles.botao, { backgroundColor: cat.cor }]}
              onPress={() => navigation.navigate(cat.rota)}
              activeOpacity={0.85}
            >
              <Text style={styles.botaoEmoji}>{cat.emoji}</Text>
              <Text style={styles.botaoTexto}>{cat.nome}</Text>
              <Text style={styles.botaoSeta}>›</Text>
            </TouchableOpacity>
          ))}
        </View>
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.pageBg },

  header: {
    backgroundColor: colors.primary,
    paddingTop: 52,
    paddingBottom: 20,
    paddingHorizontal: 20,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  headerLeft: { flexDirection: 'row', alignItems: 'center', gap: 12 },
  logo: { width: 48, height: 58, borderRadius: 10 },
  headerNome: { fontSize: 17, fontWeight: '700', color: '#fff', letterSpacing: 0.2 },
  headerSub: { fontSize: 11, color: 'rgba(255,255,255,0.5)', marginTop: 1 },
  btnConfig: {
    width: 38, height: 38, borderRadius: 10,
    backgroundColor: 'rgba(255,255,255,0.1)',
    alignItems: 'center', justifyContent: 'center',
  },
  btnConfigIcon: { fontSize: 18 },

  body: { flex: 1, padding: 20 },
  titulo: { fontSize: 20, fontWeight: '700', color: colors.text1, marginBottom: 2 },
  subtitulo: { fontSize: 13, color: colors.text3, marginBottom: 16 },

  statsContainer: { gap: 8, marginBottom: 20 },
  statCard: {
    backgroundColor: colors.surface,
    borderRadius: 12,
    borderWidth: 1,
    borderColor: colors.border,
    flexDirection: 'row',
    overflow: 'hidden',
    ...shadow.sm,
  },
  statAccent: { width: 4 },
  statContent: { flex: 1, padding: 12 },
  statNome: { fontSize: 13, fontWeight: '600', color: colors.text1, marginBottom: 10 },
  statRow: { flexDirection: 'row', alignItems: 'center' },
  statItem: { flex: 1, alignItems: 'center', gap: 3 },
  statDot: { width: 7, height: 7, borderRadius: 4 },
  statVal: { fontSize: 17, fontWeight: '700', color: colors.text1 },
  statLbl: { fontSize: 9, color: colors.text3, fontWeight: '600', textTransform: 'uppercase', letterSpacing: 0.4 },
  statDiv: { width: 1, height: 30, backgroundColor: colors.border },

  secaoTitulo: {
    fontSize: 11, fontWeight: '700', color: colors.text3,
    textTransform: 'uppercase', letterSpacing: 0.6, marginBottom: 10,
  },
  botoesContainer: { gap: 10 },
  botao: {
    flexDirection: 'row', alignItems: 'center',
    padding: 18, borderRadius: 14, gap: 12, ...shadow.md,
  },
  botaoEmoji: { fontSize: 22 },
  botaoTexto: { flex: 1, color: '#fff', fontSize: 16, fontWeight: '600' },
  botaoSeta: { color: 'rgba(255,255,255,0.5)', fontSize: 22, fontWeight: '300' },
});