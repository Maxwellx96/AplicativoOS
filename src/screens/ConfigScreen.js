import { useState, useEffect, useCallback } from 'react';
import {
  View, Text, TextInput, TouchableOpacity,
  ScrollView, StyleSheet, Alert, ActivityIndicator,
} from 'react-native';
import { getConfigBanco, postConfigBanco } from '../services/api';
import { colors, shadow } from '../theme';

const CATEGORIAS = ['Impressoras', 'Notebook', 'Computador'];
const SECOES_POR_CATEGORIA = {
  Impressoras: ['Marcas', 'Modelos', 'Defeitos', 'Verificação Padrão', 'Acessórios'],
  Notebook:    ['Marcas', 'Modelos'],
  Computador:  ['Marcas', 'Modelos'],
};

const CAT_EMOJI = { Impressoras: '🖨️', Notebook: '💻', Computador: '🖥️' };

export default function ConfigScreen() {
  const [categoriaAtiva, setCategoriaAtiva] = useState('Impressoras');
  const [secaoAtiva, setSecaoAtiva] = useState('Marcas');
  const [carregando, setCarregando] = useState(true);

  const [marcas, setMarcas] = useState([]);
  const [modelos, setModelos] = useState({});
  const [defeitos, setDefeitos] = useState([]);
  const [verificacao, setVerificacao] = useState([]);
  const [acessorios, setAcessorios] = useState([]);
  const [marcaModeloSelecionada, setMarcaModeloSelecionada] = useState(null);

  const [novaMarca, setNovaMarca] = useState('');
  const [novoModelo, setNovoModelo] = useState('');
  const [novoDefeito, setNovoDefeito] = useState('');
  const [novaVerificacao, setNovaVerificacao] = useState('');
  const [novoAcessorio, setNovoAcessorio] = useState('');

  const carregarConfig = useCallback(async () => {
    setCarregando(true);
    const dados = await getConfigBanco(categoriaAtiva);
    if (dados.sucesso) {
      setMarcas(dados.marcas || []);
      setModelos(dados.modelos || {});
      setDefeitos(dados.defeitos || []);
      setVerificacao(dados.verificacao || []);
      setAcessorios(dados.acessorios || []);
      setMarcaModeloSelecionada(dados.marcas?.[0] || null);
    } else {
      Alert.alert('Erro', 'Não foi possível carregar as configurações.');
    }
    setCarregando(false);
  }, [categoriaAtiva]);

  useEffect(() => {
    setSecaoAtiva('Marcas');
    carregarConfig();
  }, [categoriaAtiva]);

  const adicionarMarca = async () => {
    const nome = novaMarca.trim();
    if (!nome) return;
    const res = await postConfigBanco({ acao: 'add_marca', categoria: categoriaAtiva, nome });
    if (res.sucesso) { setNovaMarca(''); carregarConfig(); }
    else Alert.alert('Erro', 'Não foi possível adicionar a marca.');
  };

  const removerMarca = (marca) => {
    Alert.alert('Remover marca', `Deseja remover "${marca.nome}" e todos os seus modelos?`, [
      { text: 'Cancelar', style: 'cancel' },
      {
        text: 'Remover', style: 'destructive', onPress: async () => {
          const res = await postConfigBanco({ acao: 'del_marca', id: marca.id });
          if (res.sucesso) carregarConfig();
          else Alert.alert('Erro', 'Não foi possível remover a marca.');
        },
      },
    ]);
  };

  const adicionarModelo = async () => {
    const nome = novoModelo.trim();
    if (!nome || !marcaModeloSelecionada) return;
    const res = await postConfigBanco({ acao: 'add_modelo', marca_id: marcaModeloSelecionada.id, nome });
    if (res.sucesso) { setNovoModelo(''); carregarConfig(); }
    else Alert.alert('Erro', 'Não foi possível adicionar o modelo.');
  };

  const removerModelo = async (modelo) => {
    const res = await postConfigBanco({ acao: 'del_modelo', id: modelo.id });
    if (res.sucesso) carregarConfig();
    else Alert.alert('Erro', 'Não foi possível remover o modelo.');
  };

  const adicionarItem = async (acao, valor, setValor) => {
    const nome = valor.trim();
    if (!nome) return;
    const res = await postConfigBanco({ acao, categoria: categoriaAtiva, nome });
    if (res.sucesso) { setValor(''); carregarConfig(); }
    else Alert.alert('Erro', 'Não foi possível adicionar o item.');
  };

  const removerItem = async (acao, id) => {
    const res = await postConfigBanco({ acao, id });
    if (res.sucesso) carregarConfig();
    else Alert.alert('Erro', 'Não foi possível remover o item.');
  };

  const renderLista = (itens, onRemover) => (
    itens.length === 0
      ? <Text style={styles.vazio}>Nenhum item cadastrado</Text>
      : itens.map(item => (
        <View key={item.id} style={styles.item}>
          <Text style={styles.itemTexto}>{item.nome}</Text>
          <TouchableOpacity onPress={() => onRemover(item)} style={styles.itemBtnRemover}>
            <Text style={styles.itemRemover}>✕</Text>
          </TouchableOpacity>
        </View>
      ))
  );

  const renderInputRow = (placeholder, valor, setValor, onAdd) => (
    <View style={styles.inputRow}>
      <TextInput
        style={[styles.input, { flex: 1 }]}
        placeholder={placeholder}
        placeholderTextColor={colors.text3}
        value={valor}
        onChangeText={setValor}
        onSubmitEditing={onAdd}
        returnKeyType="done"
      />
      <TouchableOpacity style={styles.botaoAdd} onPress={onAdd}>
        <Text style={styles.botaoAddTexto}>+</Text>
      </TouchableOpacity>
    </View>
  );

  const renderSecao = () => {
    if (carregando) {
      return <ActivityIndicator size="large" color={colors.primaryMid} style={{ marginTop: 32 }} />;
    }

    switch (secaoAtiva) {
      case 'Marcas':
        return (
          <View style={styles.secao}>
            {renderInputRow('Nova marca...', novaMarca, setNovaMarca, adicionarMarca)}
            {renderLista(marcas, removerMarca)}
          </View>
        );

      case 'Modelos':
        return (
          <View style={styles.secao}>
            <Text style={styles.labelSecao}>Selecione a marca:</Text>
            <ScrollView horizontal showsHorizontalScrollIndicator={false} style={{ marginBottom: 12 }}>
              {marcas.map(marca => (
                <TouchableOpacity
                  key={marca.id}
                  style={[styles.chip, marcaModeloSelecionada?.id === marca.id && styles.chipAtivo]}
                  onPress={() => setMarcaModeloSelecionada(marca)}
                >
                  <Text style={[styles.chipTexto, marcaModeloSelecionada?.id === marca.id && styles.chipTextoAtivo]}>
                    {marca.nome}
                  </Text>
                </TouchableOpacity>
              ))}
            </ScrollView>
            {renderInputRow('Novo modelo...', novoModelo, setNovoModelo, adicionarModelo)}
            {renderLista(modelos[marcaModeloSelecionada?.nome] || [], removerModelo)}
          </View>
        );

      case 'Defeitos':
        return (
          <View style={styles.secao}>
            {renderInputRow('Novo defeito...', novoDefeito, setNovoDefeito,
              () => adicionarItem('add_defeito', novoDefeito, setNovoDefeito))}
            {renderLista(defeitos, item => removerItem('del_defeito', item.id))}
          </View>
        );

      case 'Verificação Padrão':
        return (
          <View style={styles.secao}>
            {renderInputRow('Nova verificação...', novaVerificacao, setNovaVerificacao,
              () => adicionarItem('add_verificacao', novaVerificacao, setNovaVerificacao))}
            {renderLista(verificacao, item => removerItem('del_verificacao', item.id))}
          </View>
        );

      case 'Acessórios':
        return (
          <View style={styles.secao}>
            {renderInputRow('Novo acessório...', novoAcessorio, setNovoAcessorio,
              () => adicionarItem('add_acessorio', novoAcessorio, setNovoAcessorio))}
            {renderLista(acessorios, item => removerItem('del_acessorio', item.id))}
          </View>
        );
    }
  };

  return (
    <ScrollView style={styles.scroll} contentContainerStyle={styles.container}>

      {/* Abas de categoria */}
      <View style={styles.abas}>
        {CATEGORIAS.map(cat => (
          <TouchableOpacity
            key={cat}
            style={[styles.aba, categoriaAtiva === cat && styles.abaAtiva]}
            onPress={() => setCategoriaAtiva(cat)}
          >
            <Text style={styles.abaEmoji}>{CAT_EMOJI[cat]}</Text>
            <Text style={[styles.abaTexto, categoriaAtiva === cat && styles.abaTextoAtivo]}>
              {cat}
            </Text>
          </TouchableOpacity>
        ))}
      </View>

      {/* Chips de seção */}
      <ScrollView horizontal showsHorizontalScrollIndicator={false} style={styles.secoesScroll}>
        {SECOES_POR_CATEGORIA[categoriaAtiva].map(sec => (
          <TouchableOpacity
            key={sec}
            style={[styles.secaoChip, secaoAtiva === sec && styles.secaoChipAtivo]}
            onPress={() => setSecaoAtiva(sec)}
          >
            <Text style={[styles.secaoChipTexto, secaoAtiva === sec && styles.secaoChipTextoAtivo]}>
              {sec}
            </Text>
          </TouchableOpacity>
        ))}
      </ScrollView>

      {renderSecao()}
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  scroll: { flex: 1, backgroundColor: colors.pageBg },
  container: { padding: 16, gap: 14, paddingBottom: 48 },

  // Abas
  abas: { flexDirection: 'row', gap: 8 },
  aba: {
    flex: 1, paddingVertical: 10, paddingHorizontal: 6,
    borderRadius: 10, backgroundColor: colors.surface,
    alignItems: 'center', borderWidth: 1, borderColor: colors.border,
    ...shadow.sm,
  },
  abaAtiva: { backgroundColor: colors.primary, borderColor: colors.primary },
  abaEmoji: { fontSize: 16, marginBottom: 2 },
  abaTexto: { fontSize: 10, fontWeight: '600', color: colors.text3, textAlign: 'center' },
  abaTextoAtivo: { color: '#fff' },

  // Chips de seção
  secoesScroll: { marginBottom: 4 },
  secaoChip: {
    paddingHorizontal: 14, paddingVertical: 8,
    borderRadius: 20, backgroundColor: colors.surface,
    marginRight: 8, borderWidth: 1, borderColor: colors.border,
  },
  secaoChipAtivo: { backgroundColor: colors.primaryMid, borderColor: colors.primaryMid },
  secaoChipTexto: { fontSize: 13, color: colors.text2, fontWeight: '500' },
  secaoChipTextoAtivo: { color: '#fff', fontWeight: '600' },

  // Seção
  secao: { gap: 8 },
  labelSecao: { fontSize: 11, color: colors.text3, fontWeight: '600', textTransform: 'uppercase', letterSpacing: 0.4, marginBottom: 4 },

  // Input Row
  inputRow: { flexDirection: 'row', gap: 8, alignItems: 'center' },
  input: {
    backgroundColor: colors.surface,
    borderWidth: 1, borderColor: colors.border,
    borderRadius: 10, padding: 12,
    fontSize: 14, color: colors.text1,
  },
  botaoAdd: {
    backgroundColor: colors.primaryMid,
    width: 44, height: 44,
    borderRadius: 10,
    alignItems: 'center', justifyContent: 'center',
    ...shadow.sm,
  },
  botaoAddTexto: { color: '#fff', fontSize: 24, fontWeight: '300', lineHeight: 28 },

  // Item de lista
  item: {
    flexDirection: 'row', justifyContent: 'space-between',
    alignItems: 'center', backgroundColor: colors.surface,
    borderWidth: 1, borderColor: colors.border,
    borderRadius: 10, padding: 13,
    ...shadow.sm,
  },
  itemTexto: { fontSize: 14, color: colors.text1, flex: 1 },
  itemBtnRemover: {
    width: 28, height: 28, borderRadius: 8,
    backgroundColor: '#fef2f2',
    alignItems: 'center', justifyContent: 'center',
  },
  itemRemover: { fontSize: 12, color: colors.danger, fontWeight: '700' },

  vazio: { fontSize: 13, color: colors.text3, textAlign: 'center', paddingVertical: 24 },

  // Chips de marca (seleção de modelo)
  chip: {
    paddingHorizontal: 14, paddingVertical: 7,
    borderRadius: 20, backgroundColor: colors.surface,
    marginRight: 8, borderWidth: 1, borderColor: colors.border,
  },
  chipAtivo: { backgroundColor: colors.primary, borderColor: colors.primary },
  chipTexto: { fontSize: 13, color: colors.text2 },
  chipTextoAtivo: { color: '#fff', fontWeight: '600' },
});