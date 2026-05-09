import { useState, useEffect, useLayoutEffect } from 'react';
import {
  View, Text, TextInput, TouchableOpacity,
  ScrollView, StyleSheet, Alert, ActivityIndicator,
} from 'react-native';
import RadioGroup from '../components/RadioGroup';
import SecaoFormulario from '../components/SecaoFormulario';
import FotoUpload from '../components/FotoUpload';
import { enviarOS, getConfigBanco } from '../services/api';
import { colors, formStyles } from '../theme';

export default function NotebookScreen({ navigation }) {
  useLayoutEffect(() => {
    navigation.setOptions({
      title: 'Notebook',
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
  const [impossivelTestarMotivo, setImpossivelTestarMotivo] = useState('');
  const [estadoCarcaca, setEstadoCarcaca] = useState('');
  const [estadoTeclado, setEstadoTeclado] = useState('');
  const [faltaTeclaDesc, setFaltaTeclaDesc] = useState('');
  const [estadoTouchpad, setEstadoTouchpad] = useState('');
  const [estadoLCD, setEstadoLCD] = useState('');
  const [estadoBotaoPower, setEstadoBotaoPower] = useState('');
  const [borrachaProtecao, setBorrachaProtecao] = useState('');
  const [borrachaProtecaoDesc, setBorrachaProtecaoDesc] = useState('');
  const [bateria, setBateria] = useState('');
  const [parafusos, setParafusos] = useState('');
  const [parafusosDesc, setParafusosDesc] = useState('');
  const [borrachaApoio, setBorrachaApoio] = useState('');
  const [borrachaApoioDesc, setBorrachaApoioDesc] = useState('');
  const [connectorJack, setConnectorJack] = useState('');
  const [conectoresUSB, setConectoresUSB] = useState('');
  const [cdDvd, setCdDvd] = useState('');
  const [molduraHasta, setMolduraHasta] = useState('');
  const [molduraHastaDesc, setMolduraHastaDesc] = useState('');
  const [estadoCarcacaTampa, setEstadoCarcacaTampa] = useState('');
  const [estadoDobradica, setEstadoDobradica] = useState('');
  const [carregador, setCarregador] = useState('');
  const [caboForca, setCaboForca] = useState('');
  const [fonte, setFonte] = useState('');
  const [conector, setConector] = useState('');
  const [formatacao, setFormatacao] = useState('');
  const [atualizacaoDrivers, setAtualizacaoDrivers] = useState(false);
  const [ativacaoOffice, setAtivacaoOffice] = useState(false);
  const [observacoes, setObservacoes] = useState('');
  const [reparoCarcaca, setReparoCarcaca] = useState(false);
  const [fotos, setFotos] = useState([]);
  const [enviando, setEnviando] = useState(false);

  useEffect(() => { carregarConfig(); }, []);

  const carregarConfig = async () => {
    setCarregando(true);
    const dados = await getConfigBanco('Notebook');
    if (dados.sucesso) {
      setMarcas(dados.marcas || []);
      setModelos(dados.modelos || {});
    } else {
      Alert.alert('Erro', 'Não foi possível carregar os dados.');
    }
    setCarregando(false);
  };

  const limpar = () => {
    setMarcaSelecionada(null); setModeloSelecionado(null);
    setTecnico(''); setSerialNumber(''); setNrMMAR(''); setSenha('');
    setEquipLiga(''); setImpossivelTestarMotivo('');
    setEstadoCarcaca(''); setEstadoTeclado(''); setFaltaTeclaDesc('');
    setEstadoTouchpad(''); setEstadoLCD(''); setEstadoBotaoPower('');
    setBorrachaProtecao(''); setBorrachaProtecaoDesc(''); setBateria('');
    setParafusos(''); setParafusosDesc(''); setBorrachaApoio(''); setBorrachaApoioDesc('');
    setConnectorJack(''); setConectoresUSB(''); setCdDvd('');
    setMolduraHasta(''); setMolduraHastaDesc(''); setEstadoCarcacaTampa('');
    setEstadoDobradica(''); setCarregador(''); setCaboForca('');
    setFonte(''); setConector(''); setFormatacao('');
    setAtualizacaoDrivers(false); setAtivacaoOffice(false);
    setObservacoes(''); setReparoCarcaca(false); setFotos([]);
  };

  const handleEnviar = async () => {
    if (!tecnico.trim()) { Alert.alert('Campo obrigatório', 'Informe o nome do técnico.'); return; }
    if (!marcaSelecionada) { Alert.alert('Campo obrigatório', 'Selecione a marca.'); return; }
    if (!modeloSelecionado) { Alert.alert('Campo obrigatório', 'Selecione o modelo.'); return; }
    if (!serialNumber.trim()) { Alert.alert('Campo obrigatório', 'Informe o Serial Number.'); return; }
    if (!equipLiga) { Alert.alert('Campo obrigatório', 'Informe se o equipamento liga.'); return; }

    setEnviando(true);
    const dados = {
      categoria: 'Notebook', tecnico,
      marca: marcaSelecionada.nome, modelo: modeloSelecionado.nome,
      serial_number: serialNumber, nr_mmar: nrMMAR, senha,
      equip_liga: equipLiga, impossivel_testar_motivo: impossivelTestarMotivo,
      estado_carcaca: estadoCarcaca, estado_teclado: estadoTeclado,
      falta_tecla_desc: faltaTeclaDesc, estado_touchpad: estadoTouchpad,
      estado_lcd: estadoLCD, estado_botao_power: estadoBotaoPower,
      borracha_protecao: borrachaProtecao, borracha_protecao_desc: borrachaProtecaoDesc,
      bateria, parafusos, parafusos_desc: parafusosDesc,
      borracha_apoio: borrachaApoio, borracha_apoio_desc: borrachaApoioDesc,
      connector_jack: connectorJack, conectores_usb: conectoresUSB, cd_dvd: cdDvd,
      moldura_hasta: molduraHasta, moldura_hasta_desc: molduraHastaDesc,
      estado_carcaca_tampa: estadoCarcacaTampa, estado_dobradica: estadoDobradica,
      carregador, cabo_forca: caboForca, fonte, conector, formatacao,
      atualizacao_drivers: atualizacaoDrivers, ativacao_office: ativacaoOffice,
      observacoes, reparo_carcaca: reparoCarcaca, fotos,
    };

    const resultado = await enviarOS(dados);
    setEnviando(false);

    if (resultado.sucesso) {
      Alert.alert('OS enviada! ✓', 'Ordem de serviço registrada com sucesso.', [
        { text: 'OK', onPress: limpar },
      ]);
    } else {
      Alert.alert('Erro', resultado.mensagem);
    }
  };

  const CheckItem = ({ label, valor, onPress }) => (
    <TouchableOpacity
      style={[formStyles.checkItem, valor && formStyles.checkItemMarcado]}
      onPress={onPress}
      activeOpacity={0.7}
    >
      <View style={[formStyles.checkbox, valor && formStyles.checkboxMarcado]}>
        {valor && <Text style={formStyles.check}>✓</Text>}
      </View>
      <Text style={[formStyles.checkTexto, valor && formStyles.checkTextoMarcado]}>{label}</Text>
    </TouchableOpacity>
  );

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
        <TextInput style={formStyles.input} placeholder="Nome do técnico" value={tecnico} onChangeText={setTecnico} />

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
              <TouchableOpacity key={marca.id} style={formStyles.dropdownItem}
                onPress={() => { setMarcaSelecionada(marca); setModeloSelecionado(null); setMostrarMarcas(false); }}>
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
            setMostrarModelos(!mostrarModelos); setMostrarMarcas(false);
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
              <TouchableOpacity key={modelo.id} style={formStyles.dropdownItem}
                onPress={() => { setModeloSelecionado(modelo); setMostrarModelos(false); }}>
                <Text style={formStyles.dropdownTexto}>{modelo.nome}</Text>
              </TouchableOpacity>
            ))}
          </View>
        )}

        <Text style={[formStyles.label, { marginTop: 12 }]}>Serial Number *</Text>
        <TextInput style={formStyles.input} placeholder="Serial number" value={serialNumber} onChangeText={setSerialNumber} autoCapitalize="characters" />

        <Text style={[formStyles.label, { marginTop: 12 }]}>Nº MMAR</Text>
        <TextInput style={formStyles.input} placeholder="Número MMAR" value={nrMMAR} onChangeText={setNrMMAR} />

        <Text style={[formStyles.label, { marginTop: 12 }]}>Senha do Equipamento</Text>
        <TextInput style={formStyles.input} placeholder="Senha (se houver)" value={senha} onChangeText={setSenha} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Equipamento Liga? *">
        <RadioGroup opcoes={['Sim', 'Não', 'Impossível testar']} selecionado={equipLiga} onChange={setEquipLiga} />
        {equipLiga === 'Impossível testar' && (
          <TextInput style={[formStyles.input, { marginTop: 8 }]} placeholder="Informe o motivo..." value={impossivelTestarMotivo} onChangeText={setImpossivelTestarMotivo} />
        )}
      </SecaoFormulario>

      <SecaoFormulario titulo="Estado da Carcaça">
        <RadioGroup opcoes={['OK', 'Riscado', 'Quebrado']} selecionado={estadoCarcaca} onChange={setEstadoCarcaca} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Estado do Teclado">
        <RadioGroup opcoes={['OK', 'Falta Tecla', 'Teclado em curto']} selecionado={estadoTeclado} onChange={setEstadoTeclado} />
        {estadoTeclado === 'Falta Tecla' && (
          <TextInput style={[formStyles.input, { marginTop: 8 }]} placeholder="Descreva as teclas que faltam..." value={faltaTeclaDesc} onChangeText={setFaltaTeclaDesc} />
        )}
      </SecaoFormulario>

      <SecaoFormulario titulo="Estado do Touchpad">
        <RadioGroup opcoes={['OK', 'Riscado', 'Não funciona']} selecionado={estadoTouchpad} onChange={setEstadoTouchpad} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Estado do LCD">
        <RadioGroup opcoes={['OK', 'Riscado', 'Quebrado', 'Listra']} selecionado={estadoLCD} onChange={setEstadoLCD} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Estado do Botão Power">
        <RadioGroup opcoes={['OK', 'Avaria', 'Não clica']} selecionado={estadoBotaoPower} onChange={setEstadoBotaoPower} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Borracha de Proteção">
        <RadioGroup opcoes={['OK', 'Faltam', 'Não tem']} selecionado={borrachaProtecao} onChange={setBorrachaProtecao} />
        {borrachaProtecao === 'Faltam' && (
          <TextInput style={[formStyles.input, { marginTop: 8 }]} placeholder="Descreva quais faltam..." value={borrachaProtecaoDesc} onChangeText={setBorrachaProtecaoDesc} />
        )}
      </SecaoFormulario>

      <SecaoFormulario titulo="Bateria">
        <RadioGroup opcoes={['OK', 'Não tem']} selecionado={bateria} onChange={setBateria} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Parafusos">
        <RadioGroup opcoes={['OK', 'Faltam', 'Não tem']} selecionado={parafusos} onChange={setParafusos} />
        {parafusos === 'Faltam' && (
          <TextInput style={[formStyles.input, { marginTop: 8 }]} placeholder="Descreva quais faltam..." value={parafusosDesc} onChangeText={setParafusosDesc} />
        )}
      </SecaoFormulario>

      <SecaoFormulario titulo="Borracha de Apoio">
        <RadioGroup opcoes={['OK', 'Faltam', 'Não tem']} selecionado={borrachaApoio} onChange={setBorrachaApoio} />
        {borrachaApoio === 'Faltam' && (
          <TextInput style={[formStyles.input, { marginTop: 8 }]} placeholder="Descreva quais faltam..." value={borrachaApoioDesc} onChangeText={setBorrachaApoioDesc} />
        )}
      </SecaoFormulario>

      <SecaoFormulario titulo="Conector Jack">
        <RadioGroup opcoes={['OK', 'Danificado', 'Não tem']} selecionado={connectorJack} onChange={setConnectorJack} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Conectores USB / Ethernet">
        <RadioGroup opcoes={['OK', 'Danificados']} selecionado={conectoresUSB} onChange={setConectoresUSB} />
      </SecaoFormulario>

      <SecaoFormulario titulo="CD / DVD / DVDRW">
        <RadioGroup opcoes={['OK', 'Modelo não tem', 'Não tem', 'Quebrado']} selecionado={cdDvd} onChange={setCdDvd} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Moldura da Hasta">
        <RadioGroup opcoes={['OK', 'Falta', 'Danificado']} selecionado={molduraHasta} onChange={setMolduraHasta} />
        {molduraHasta === 'Falta' && (
          <TextInput style={[formStyles.input, { marginTop: 8 }]} placeholder="Descreva o que falta..." value={molduraHastaDesc} onChangeText={setMolduraHastaDesc} />
        )}
      </SecaoFormulario>

      <SecaoFormulario titulo="Estado da Carcaça (Tampa)">
        <RadioGroup opcoes={['OK', 'Riscado', 'Quebrado']} selecionado={estadoCarcacaTampa} onChange={setEstadoCarcacaTampa} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Estado da Dobradiça">
        <RadioGroup opcoes={['OK', 'Leve Inflexibilidade', 'Comprometida']} selecionado={estadoDobradica} onChange={setEstadoDobradica} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Carregador">
        <RadioGroup opcoes={['Sim', 'Não']} selecionado={carregador} onChange={setCarregador} />
        {carregador === 'Sim' && (
          <View style={{ gap: 10, marginTop: 8 }}>
            <Text style={formStyles.label}>Cabo de Força</Text>
            <RadioGroup opcoes={['OK', 'Falta', 'Danificado']} selecionado={caboForca} onChange={setCaboForca} />
            <Text style={formStyles.label}>Fonte</Text>
            <RadioGroup opcoes={['OK', 'Falta', 'Danificado']} selecionado={fonte} onChange={setFonte} />
            <Text style={formStyles.label}>Conector</Text>
            <RadioGroup opcoes={['OK', 'Falta', 'Danificado']} selecionado={conector} onChange={setConector} />
          </View>
        )}
      </SecaoFormulario>

      <SecaoFormulario titulo="Formatação">
        <RadioGroup opcoes={['Com Backup', 'Sem Backup']} selecionado={formatacao} onChange={setFormatacao} />
        <CheckItem label="Atualizações de Drivers" valor={atualizacaoDrivers} onPress={() => setAtualizacaoDrivers(!atualizacaoDrivers)} />
        <CheckItem label="Ativação Office / Windows" valor={ativacaoOffice} onPress={() => setAtivacaoOffice(!ativacaoOffice)} />
      </SecaoFormulario>

      <SecaoFormulario titulo="Observações">
        <TextInput
          style={[formStyles.input, formStyles.textarea]}
          placeholder="Descreva detalhes adicionais..."
          value={observacoes} onChangeText={setObservacoes}
          multiline numberOfLines={4} textAlignVertical="top"
        />
      </SecaoFormulario>

      <SecaoFormulario titulo="Reparo na Carcaça">
        <CheckItem
          label="Carcaça Danificada. Cliente autoriza a abertura da máquina e está ciente do risco de agravar a avaria."
          valor={reparoCarcaca}
          onPress={() => setReparoCarcaca(!reparoCarcaca)}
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
        <Text style={formStyles.botaoEnviarTexto}>{enviando ? 'Enviando...' : 'Enviar OS'}</Text>
      </TouchableOpacity>

    </ScrollView>
  );
}

const styles = StyleSheet.create({});