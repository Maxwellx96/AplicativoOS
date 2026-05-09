import { useState, useEffect } from 'react';
import {
  View, Text, TextInput, TouchableOpacity,
  ScrollView, StyleSheet, Alert, ActivityIndicator,
} from 'react-native';
import DefeitosCheckbox from './DefeitosCheckbox';
import FotoUpload from './FotoUpload';
import SecaoFormulario from './SecaoFormulario';
import { enviarOS, getConfigBanco } from '../services/api';
import { colors, formStyles } from '../theme';

export default function FormOS({ categoria }) {
  const [carregando, setCarregando] = useState(true);
  const [marcas, setMarcas] = useState([]);
  const [modelos, setModelos] = useState({});
  const [defeitos, setDefeitos] = useState([]);
  const [verificacaoPadrao, setVerificacaoPadrao] = useState([]);
  const [acessorios, setAcessorios] = useState([]);

  const [tecnico, setTecnico] = useState('');
  const [serialNumber, setSerialNumber] = useState('');
  const [marcaSelecionada, setMarcaSelecionada] = useState(null);
  const [modeloSelecionado, setModeloSelecionado] = useState(null);
  const [defeitosSelecionados, setDefeitosSelecionados] = useState([]);
  const [verificacoesSelecionadas, setVerificacoesSelecionadas] = useState([]);
  const [acessoriosSelecionados, setAcessoriosSelecionados] = useState([]);
  const [cartuchosDesc, setCartuchosDesc] = useState('');
  const [observacoes, setObservacoes] = useState('');
  const [fotos, setFotos] = useState([]);
  const [mostrarMarcas, setMostrarMarcas] = useState(false);
  const [mostrarModelos, setMostrarModelos] = useState(false);
  const [enviando, setEnviando] = useState(false);

  useEffect(() => { carregarConfig(); }, [categoria]);

  const carregarConfig = async () => {
    setCarregando(true);
    const dados = await getConfigBanco(categoria);
    if (dados.sucesso) {
      setMarcas(dados.marcas || []);
      setModelos(dados.modelos || {});
      setDefeitos((dados.defeitos || []).map(d => d.nome));
      setVerificacaoPadrao((dados.verificacao || []).map(v => v.nome));
      setAcessorios((dados.acessorios || []).map(a => a.nome));
    } else {
      Alert.alert('Erro', 'Não foi possível carregar os dados. Verifique a conexão.');
    }
    setCarregando(false);
  };

  const limparFormulario = () => {
    setTecnico(''); setSerialNumber('');
    setMarcaSelecionada(null); setModeloSelecionado(null);
    setDefeitosSelecionados([]); setVerificacoesSelecionadas([]);
    setAcessoriosSelecionados([]); setCartuchosDesc('');
    setObservacoes(''); setFotos([]);
  };

  const handleAcessorio = (acessorio) => {
    if (acessoriosSelecionados.includes(acessorio)) {
      setAcessoriosSelecionados(acessoriosSelecionados.filter(a => a !== acessorio));
      if (acessorio === 'Cartucho(s)') setCartuchosDesc('');
    } else {
      setAcessoriosSelecionados([...acessoriosSelecionados, acessorio]);
    }
  };

  const handleEnviar = async () => {
    if (!tecnico.trim())          { Alert.alert('Campo obrigatório', 'Informe o nome do técnico.'); return; }
    if (!marcaSelecionada)        { Alert.alert('Campo obrigatório', 'Selecione a marca.'); return; }
    if (!modeloSelecionado)       { Alert.alert('Campo obrigatório', 'Selecione o modelo.'); return; }
    if (!serialNumber.trim())     { Alert.alert('Campo obrigatório', 'Informe o Serial Number.'); return; }
    if (defeitosSelecionados.length === 0) { Alert.alert('Campo obrigatório', 'Selecione ao menos um defeito.'); return; }

    setEnviando(true);

    const dados = {
      categoria, tecnico,
      serial_number: serialNumber,
      marca: marcaSelecionada.nome,
      modelo: modeloSelecionado.nome,
      defeitos: defeitosSelecionados,
      verificacao_padrao: verificacoesSelecionadas,
      acessorios: acessoriosSelecionados,
      cartuchos_desc: cartuchosDesc,
      observacoes, fotos,
    };

    const resultado = await enviarOS(dados);
    setEnviando(false);

    if (resultado.sucesso) {
      Alert.alert('OS enviada! ✓', 'Ordem de serviço registrada com sucesso.', [
        { text: 'OK', onPress: limparFormulario },
      ]);
    } else {
      Alert.alert('Erro', resultado.mensagem);
    }
  };

  if (carregando) {
    return (
      <View style={formStyles.carregando}>
        <ActivityIndicator size="large" color={colors.primaryMid} />
        <Text style={formStyles.carregandoTexto}>Carregando dados...</Text>
      </View>
    );
  }

  return (
    <ScrollView style={formStyles.scroll} contentContainerStyle={formStyles.container}>

      <SecaoFormulario titulo="Identificação">
        <Text style={formStyles.label}>Técnico *</Text>
        <TextInput
          style={formStyles.input}
          placeholder="Nome do técnico"
          value={tecnico}
          onChangeText={setTecnico}
        />

        <Text style={[formStyles.label, { marginTop: 12 }]}>Marca *</Text>
        <TouchableOpacity
          style={formStyles.select}
          onPress={() => { setMostrarMarcas(!mostrarMarcas); setMostrarModelos(false); }}
        >
          <Text style={marcaSelecionada ? formStyles.selectTexto : formStyles.selectPlaceholder}>
            {marcaSelecionada?.nome || 'Selecione a marca'}
          </Text>
          <Text style={formStyles.seta}>{mostrarMarcas ? '▲' : '▼'}</Text>
        </TouchableOpacity>
        {mostrarMarcas && (
          <View style={formStyles.dropdown}>
            {marcas.map(marca => (
              <TouchableOpacity
                key={marca.id}
                style={formStyles.dropdownItem}
                onPress={() => { setMarcaSelecionada(marca); setModeloSelecionado(null); setMostrarMarcas(false); }}
              >
                <Text style={formStyles.dropdownTexto}>{marca.nome}</Text>
              </TouchableOpacity>
            ))}
          </View>
        )}

        <Text style={[formStyles.label, { marginTop: 12 }]}>Modelo *</Text>
        <TouchableOpacity
          style={[formStyles.select, !marcaSelecionada && formStyles.selectDesabilitado]}
          onPress={() => {
            if (!marcaSelecionada) { Alert.alert('Atenção', 'Selecione a marca primeiro.'); return; }
            setMostrarModelos(!mostrarModelos);
            setMostrarMarcas(false);
          }}
        >
          <Text style={modeloSelecionado ? formStyles.selectTexto : formStyles.selectPlaceholder}>
            {modeloSelecionado?.nome || 'Selecione o modelo'}
          </Text>
          <Text style={formStyles.seta}>{mostrarModelos ? '▲' : '▼'}</Text>
        </TouchableOpacity>
        {mostrarModelos && marcaSelecionada && (
          <View style={formStyles.dropdown}>
            {(modelos[marcaSelecionada.nome] || []).map(modelo => (
              <TouchableOpacity
                key={modelo.id}
                style={formStyles.dropdownItem}
                onPress={() => { setModeloSelecionado(modelo); setMostrarModelos(false); }}
              >
                <Text style={formStyles.dropdownTexto}>{modelo.nome}</Text>
              </TouchableOpacity>
            ))}
          </View>
        )}

        <Text style={[formStyles.label, { marginTop: 12 }]}>Serial Number *</Text>
        <TextInput
          style={formStyles.input}
          placeholder="Digite o serial number"
          value={serialNumber}
          onChangeText={setSerialNumber}
          autoCapitalize="characters"
        />
      </SecaoFormulario>

      <SecaoFormulario titulo="Defeitos *">
        <DefeitosCheckbox
          defeitos={defeitos}
          selecionados={defeitosSelecionados}
          onChange={setDefeitosSelecionados}
        />
      </SecaoFormulario>

      {verificacaoPadrao.length > 0 && (
        <SecaoFormulario titulo="Verificação Padrão">
          <DefeitosCheckbox
            defeitos={verificacaoPadrao}
            selecionados={verificacoesSelecionadas}
            onChange={setVerificacoesSelecionadas}
          />
        </SecaoFormulario>
      )}

      {acessorios.length > 0 && (
        <SecaoFormulario titulo="Acessórios">
          {acessorios.map(acessorio => {
            const marcado = acessoriosSelecionados.includes(acessorio);
            return (
              <View key={acessorio}>
                <TouchableOpacity
                  style={[styles.checkItem, marcado && styles.checkItemMarcado]}
                  onPress={() => handleAcessorio(acessorio)}
                  activeOpacity={0.7}
                >
                  <View style={[styles.checkbox, marcado && styles.checkboxMarcado]}>
                    {marcado && <Text style={styles.check}>✓</Text>}
                  </View>
                  <Text style={[styles.checkTexto, marcado && styles.checkTextoMarcado]}>
                    {acessorio}
                  </Text>
                </TouchableOpacity>
                {acessorio === 'Cartucho(s)' && marcado && (
                  <TextInput
                    style={[formStyles.input, { marginTop: 6 }]}
                    placeholder="Descreva os cartuchos..."
                    value={cartuchosDesc}
                    onChangeText={setCartuchosDesc}
                  />
                )}
              </View>
            );
          })}
        </SecaoFormulario>
      )}

      <SecaoFormulario titulo="Observações">
        <TextInput
          style={[formStyles.input, formStyles.textarea]}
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
        style={[formStyles.botaoEnviar, enviando && formStyles.botaoEnviando]}
        onPress={handleEnviar}
        disabled={enviando}
      >
        <Text style={formStyles.botaoEnviarTexto}>
          {enviando ? 'Enviando...' : 'Enviar OS'}
        </Text>
      </TouchableOpacity>

    </ScrollView>
  );
}

const styles = StyleSheet.create({
  checkItem: {
    flexDirection: 'row',
    alignItems: 'center',
    padding: 13,
    borderRadius: 10,
    borderWidth: 1,
    borderColor: colors.border,
    backgroundColor: colors.surface,
    gap: 10,
    marginBottom: 8,
  },
  checkItemMarcado: {
    borderColor: colors.primaryMid,
    backgroundColor: colors.primaryLight,
  },
  checkbox: {
    width: 20, height: 20,
    borderRadius: 5,
    borderWidth: 1.5,
    borderColor: colors.borderMd,
    alignItems: 'center',
    justifyContent: 'center',
    flexShrink: 0,
  },
  checkboxMarcado: {
    backgroundColor: colors.primaryMid,
    borderColor: colors.primaryMid,
  },
  check: { color: '#fff', fontSize: 12, fontWeight: 'bold' },
  checkTexto: { fontSize: 14, color: colors.text2, flex: 1 },
  checkTextoMarcado: { color: colors.primary, fontWeight: '500' },
});