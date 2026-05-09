import { useState, useEffect, useLayoutEffect } from 'react';
import {
  View, Text, TextInput, TouchableOpacity,
  ScrollView, StyleSheet, Alert, ActivityIndicator,
} from 'react-native';
import RadioGroup from '../components/RadioGroup';
import SecaoFormulario from '../components/SecaoFormulario';
import FotoUpload from '../components/FotoUpload';
import { enviarOS, getConfigBanco } from '../services/api';

export default function ComputadorScreen({ navigation }) {
  useLayoutEffect(() => {
    navigation.setOptions({
      headerRight: () => (
        <TouchableOpacity onPress={() => navigation.navigate('Config')} style={{ marginRight: 16 }}>
          <Text style={{ fontSize: 22 }}>⚙️</Text>
        </TouchableOpacity>
      ),
    });
  }, [navigation]);

  const [carregando, setCarregando] = useState(true);
  const [marcas, setMarcas] = useState([]);
  const [modelos, setModelos] = useState({});
  const [marcaSelecionada, setMarcaSelecionada] = useState(null);
  const [modeloSelecionado, setModeloSelecionado] = useState(null);
  const [mostrarMarcas, setMostrarMarcas] = useState(false);
  const [mostrarModelos, setMostrarModelos] = useState(false);

  const [tecnico, setTecnico] = useState('');
  const [serialNumber, setSerialNumber] = useState('');
  const [nrMMAR, setNrMMAR] = useState('');
  const [senha, setSenha] = useState('');
  const [equipLiga, setEquipLiga] = useState('');
  const [chaveSeletora, setChaveSeletora] = useState('');
  const [fonteFunciona, setFonteFunciona] = useState('');
  const [fonteImpossivelMotivo, setFonteImpossivelMotivo] = useState('');
  const [apresentaImagem, setApresentaImagem] = useState('');
  const [caboForca, setCaboForca] = useState('');
  const [carcacaGabinete, setCarcacaGabinete] = useState('');
  const [tampaLateral, setTampaLateral] = useState('');
  const [formatacao, setFormatacao] = useState('');
  const [atualizacaoDrivers, setAtualizacaoDrivers] = useState(false);
  const [ativacaoOffice, setAtivacaoOffice] = useState(false);
  const [observacoes, setObservacoes] = useState('');
  const [fotos, setFotos] = useState([]);
  const [enviando, setEnviando] = useState(false);

  useEffect(() => {
    carregarConfig();
  }, []);

  const carregarConfig = async () => {
    setCarregando(true);
    const dados = await getConfigBanco('Computador');
    if (dados.sucesso) {
      setMarcas(dados.marcas || []);
      setModelos(dados.modelos || {});
    } else {
      Alert.alert('Erro', 'Não foi possível carregar os dados. Verifique a conexão.');
    }
    setCarregando(false);
  };

  const limpar = () => {
    setMarcaSelecionada(null); setModeloSelecionado(null);
    setTecnico(''); setSerialNumber(''); setNrMMAR(''); setSenha('');
    setEquipLiga(''); setChaveSeletora(''); setFonteFunciona('');
    setFonteImpossivelMotivo(''); setApresentaImagem(''); setCaboForca('');
    setCarcacaGabinete(''); setTampaLateral(''); setFormatacao('');
    setAtualizacaoDrivers(false); setAtivacaoOffice(false);
    setObservacoes(''); setFotos([]);
  };

  const handleEnviar = async () => {
    if (!tecnico.trim()) { Alert.alert('Campo obrigatório', 'Informe o nome do técnico.'); return; }
    if (!marcaSelecionada) { Alert.alert('Campo obrigatório', 'Selecione a marca.'); return; }
    if (!modeloSelecionado) { Alert.alert('Campo obrigatório', 'Selecione o modelo.'); return; }
    if (!serialNumber.trim()) { Alert.alert('Campo obrigatório', 'Informe o Serial Number.'); return; }
    if (!equipLiga) { Alert.alert('Campo obrigatório', 'Informe se o equipamento liga.'); return; }

    setEnviando(true);

    const dados = {
      categoria: 'Computador',
      tecnico,
      marca: marcaSelecionada.nome,
      modelo: modeloSelecionado.nome,
      serial_number: serialNumber,
      nr_mmar: nrMMAR, senha,
      equip_liga: equipLiga,
      chave_seletora: chaveSeletora,
      fonte_funciona: fonteFunciona,
      fonte_impossivel_motivo: fonteImpossivelMotivo,
      apresenta_imagem: apresentaImagem,
      cabo_forca: caboForca,
      carcaca_gabinete: carcacaGabinete,
      tampa_lateral: tampaLateral,
      formatacao,
      atualizacao_drivers: atualizacaoDrivers,
      ativacao_office: ativacaoOffice,
      observacoes,
      fotos,
    };

    const resultado = await enviarOS(dados);
    setEnviando(false);

    if (resultado.sucesso) {
      Alert.alert('OS enviada!', 'Ordem de serviço registrada com sucesso.', [
        { text: 'OK', onPress: limpar },
      ]);
    } else {
      Alert.alert('Erro', resultado.mensagem);
    }
  };

  const CheckItem = ({ label, valor, onPress }) => (
    <TouchableOpacity
      style={[styles.checkItem, valor && styles.checkItemMarcado]}
      onPress={onPress}
      activeOpacity={0.7}
    >
      <View style={[styles.checkbox, valor && styles.checkboxMarcado]}>
        {valor && <Text style={styles.check}>✓</Text>}
      </View>
      <Text style={[styles.checkTexto, valor && styles.checkTextoMarcado]}>{label}</Text>
    </TouchableOpacity>
  );

  if (carregando) {
    return (
      <View style={styles.carregando}>
        <ActivityIndicator size="large" color="#1e3a5f" />
        <Text style={styles.carregandoTexto}>Carregando dados...</Text>
      </View>
    );
  }

  return (
    <ScrollView style={styles.scroll} contentContainerStyle={styles.container}>

      <SecaoFormulario titulo="Identificação">
        <Text style={styles.label}>Técnico *</Text>
        <TextInput style={styles.input} placeholder="Nome do técnico" value={tecnico} onChangeText={setTecnico} />

        <Text style={styles.label}>Marca *</Text>
        <TouchableOpacity
          style={styles.select}
          onPress={() => { setMostrarMarcas(!mostrarMarcas); setMostrarModelos(false); }}
        >
          <Text style={marcaSelecionada ? styles.selectTexto : styles.selectPlaceholder}>
            {marcaSelecionada?.nome || 'Selecione a marca'}
          </Text>
          <Text style={styles.seta}>{mostrarMarcas ? '▲' : '▼'}</Text>
        </TouchableOpacity>
        {mostrarMarcas && (
          <View style={styles.dropdown}>
            {marcas.map(marca => (
              <TouchableOpacity
                key={marca.id}
                style={styles.dropdownItem}
                onPress={() => { setMarcaSelecionada(marca); setModeloSelecionado(null); setMostrarMarcas(false); }}
              >
                <Text style={styles.dropdownTexto}>{marca.nome}</Text>
              </TouchableOpacity>
            ))}
          </View>
        )}

        <Text style={styles.label}>Modelo *</Text>
        <TouchableOpacity
          style={[styles.select, !marcaSelecionada && styles.selectDesabilitado]}
          onPress={() => {
            if (!marcaSelecionada) { Alert.alert('Atenção', 'Selecione a marca primeiro.'); return; }
            setMostrarModelos(!mostrarModelos);
            setMostrarMarcas(false);
          }}
        >
          <Text style={modeloSelecionado ? styles.selectTexto : styles.selectPlaceholder}>
            {modeloSelecionado?.nome || 'Selecione o modelo'}
          </Text>
          <Text style={styles.seta}>{mostrarModelos ? '▲' : '▼'}</Text>
        </TouchableOpacity>
        {mostrarModelos && marcaSelecionada && (
          <View style={styles.dropdown}>
            {(modelos[marcaSelecionada.nome] || []).map(modelo => (
              <TouchableOpacity
                key={modelo.id}
                style={styles.dropdownItem}
                onPress={() => { setModeloSelecionado(modelo); setMostrarModelos(false); }}
              >
                <Text style={styles.dropdownTexto}>{modelo.nome}</Text>
              </TouchableOpacity>
            ))}
          </View>
        )}

        <Text style={styles.label}>Serial Number *</Text>
        <TextInput style={styles.input} placeholder="Serial number" value={serialNumber} onChangeText={setSerialNumber} autoCapitalize="characters" />
        <Text style={styles.label}>Nº MMAR</Text>
        <TextInput style={styles.input} placeholder="Número MMAR" value={nrMMAR} onChangeText={setNrMMAR} />
        <Text style={styles.label}>Senha do Equipamento</Text>
        <TextInput style={styles.input} placeholder="Senha (se houver)" value={senha} onChangeText={setSenha} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Equipamento Liga? *">
        <RadioGroup opcoes={['Sim', 'Não']} selecionado={equipLiga} onChange={setEquipLiga} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Estado da Chave Seletora">
        <RadioGroup opcoes={['110v', '220v', 'Bivolt']} selecionado={chaveSeletora} onChange={setChaveSeletora} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Fonte Funciona?">
        <RadioGroup opcoes={['Sim', 'Não', 'Impossível testar']} selecionado={fonteFunciona} onChange={setFonteFunciona} />
        {fonteFunciona === 'Impossível testar' && (
          <TextInput style={[styles.input, { marginTop: 8 }]} placeholder="Informe o motivo..." value={fonteImpossivelMotivo} onChangeText={setFonteImpossivelMotivo} />
        )}
      </SecaoFormulario>

      <SecaoFormulario titulo="Máquina Apresenta Imagem?">
        <RadioGroup opcoes={['Sim', 'Não']} selecionado={apresentaImagem} onChange={setApresentaImagem} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Cabo de Força">
        <RadioGroup opcoes={['Sim', 'Não']} selecionado={caboForca} onChange={setCaboForca} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Carcaça Gabinete">
        <RadioGroup opcoes={['OK', 'Danificado', 'Arranhado']} selecionado={carcacaGabinete} onChange={setCarcacaGabinete} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Tampa Lateral">
        <RadioGroup opcoes={['Sim', 'Não']} selecionado={tampaLateral} onChange={setTampaLateral} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Formatação">
        <RadioGroup opcoes={['Com Backup', 'Sem Backup']} selecionado={formatacao} onChange={setFormatacao} />
        <CheckItem label="Atualizações de Drivers" valor={atualizacaoDrivers} onPress={() => setAtualizacaoDrivers(!atualizacaoDrivers)} />
        <CheckItem label="Ativação Office / Windows" valor={ativacaoOffice} onPress={() => setAtivacaoOffice(!ativacaoOffice)} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Observações">
        <TextInput
          style={[styles.input, styles.textarea]}
          placeholder="Descreva detalhes adicionais..."
          value={observacoes}
          onChangeText={setObservacoes}
          multiline
          numberOfLines={4}
          textAlignVertical="top"
        />
      </SecaoFormulario>

      <SecaoFormulario titulo="Fotos (opcional)">
        <FotoUpload fotos={fotos} onChange={setFotos} />
      </SecaoFormulario>

      <TouchableOpacity
        style={[styles.botaoEnviar, enviando && styles.botaoEnviando]}
        onPress={handleEnviar}
        disabled={enviando}
      >
        <Text style={styles.botaoEnviarTexto}>{enviando ? 'Enviando...' : 'Enviar OS'}</Text>
      </TouchableOpacity>

    </ScrollView>
  );
}

const styles = StyleSheet.create({
  carregando: { flex: 1, alignItems: 'center', justifyContent: 'center', backgroundColor: '#f0f4f8', gap: 12 },
  carregandoTexto: { fontSize: 14, color: '#6b7280' },
  scroll: { flex: 1, backgroundColor: '#f0f4f8' },
  container: { padding: 16, gap: 12, paddingBottom: 40 },
  label: { fontSize: 13, fontWeight: '600', color: '#374151', marginBottom: 4 },
  input: { backgroundColor: '#f9fafb', borderWidth: 1, borderColor: '#d1d5db', borderRadius: 8, padding: 12, fontSize: 14, color: '#111827' },
  textarea: { minHeight: 90 },
  select: { backgroundColor: '#f9fafb', borderWidth: 1, borderColor: '#d1d5db', borderRadius: 8, padding: 12, flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center' },
  selectDesabilitado: { backgroundColor: '#f3f4f6' },
  selectTexto: { fontSize: 14, color: '#111827' },
  selectPlaceholder: { fontSize: 14, color: '#9ca3af' },
  seta: { fontSize: 11, color: '#6b7280' },
  dropdown: { backgroundColor: '#fff', borderWidth: 1, borderColor: '#d1d5db', borderRadius: 8, marginTop: 4, overflow: 'hidden' },
  dropdownItem: { padding: 12, borderBottomWidth: 0.5, borderBottomColor: '#e5e7eb' },
  dropdownTexto: { fontSize: 14, color: '#111827' },
  checkItem: { flexDirection: 'row', alignItems: 'center', padding: 12, borderRadius: 8, borderWidth: 1, borderColor: '#d1d5db', backgroundColor: '#fff', gap: 10, marginBottom: 8 },
  checkItemMarcado: { borderColor: '#1e3a5f', backgroundColor: '#eaf0f8' },
  checkbox: { width: 20, height: 20, borderRadius: 4, borderWidth: 1.5, borderColor: '#9ca3af', alignItems: 'center', justifyContent: 'center', flexShrink: 0 },
  checkboxMarcado: { backgroundColor: '#1e3a5f', borderColor: '#1e3a5f' },
  check: { color: '#fff', fontSize: 13, fontWeight: 'bold' },
  checkTexto: { fontSize: 13, color: '#374151', flex: 1 },
  checkTextoMarcado: { color: '#1e3a5f', fontWeight: '500' },
  botaoEnviar: { backgroundColor: '#1e3a5f', padding: 16, borderRadius: 10, alignItems: 'center', marginTop: 8 },
  botaoEnviando: { backgroundColor: '#6b7280' },
  botaoEnviarTexto: { color: '#fff', fontSize: 16, fontWeight: 'bold' },
});