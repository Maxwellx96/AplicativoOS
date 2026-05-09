import * as FileSystem from 'expo-file-system';

const BASE_URL = 'https://brown-beaver-120199.hostingersite.com/API_PAINEL';
const CONFIG_GET = `${BASE_URL}/repositories/config_get.php`;
const CONFIG_POST = `${BASE_URL}/repositories/config_post.php`;

const ENDPOINTS = {
  Impressoras: `${BASE_URL}/repositories/os_impressoras.php`,
  Notebook:    `${BASE_URL}/repositories/os_notebook.php`,
  Computador:  `${BASE_URL}/repositories/os_computador.php`,
};

export async function enviarOS(dados) {
  try {
    const formData = new FormData();

    // Campos comuns
    formData.append('tecnico', dados.tecnico || '');
    formData.append('marca', dados.marca || '');
    formData.append('modelo', dados.modelo || '');
    formData.append('serial_number', dados.serial_number || '');
    formData.append('observacoes', dados.observacoes || '');

    // Campos específicos por categoria
    if (dados.categoria === 'Impressoras') {
      formData.append('defeitos', JSON.stringify(dados.defeitos || []));
      formData.append('verificacao_padrao', JSON.stringify(dados.verificacao_padrao || []));
      formData.append('acessorios', JSON.stringify(dados.acessorios || []));
      formData.append('cartuchos_desc', dados.cartuchos_desc || '');
    }

    if (dados.categoria === 'Notebook') {
      formData.append('nr_mmar', dados.nr_mmar || '');
      formData.append('senha', dados.senha || '');
      formData.append('equip_liga', dados.equip_liga || '');
      formData.append('impossivel_testar_motivo', dados.impossivel_testar_motivo || '');
      formData.append('estado_carcaca', dados.estado_carcaca || '');
      formData.append('estado_teclado', dados.estado_teclado || '');
      formData.append('falta_tecla_desc', dados.falta_tecla_desc || '');
      formData.append('estado_touchpad', dados.estado_touchpad || '');
      formData.append('estado_lcd', dados.estado_lcd || '');
      formData.append('estado_botao_power', dados.estado_botao_power || '');
      formData.append('borracha_protecao', dados.borracha_protecao || '');
      formData.append('borracha_protecao_desc', dados.borracha_protecao_desc || '');
      formData.append('bateria', dados.bateria || '');
      formData.append('parafusos', dados.parafusos || '');
      formData.append('parafusos_desc', dados.parafusos_desc || '');
      formData.append('borracha_apoio', dados.borracha_apoio || '');
      formData.append('borracha_apoio_desc', dados.borracha_apoio_desc || '');
      formData.append('connector_jack', dados.connector_jack || '');
      formData.append('conectores_usb', dados.conectores_usb || '');
      formData.append('cd_dvd', dados.cd_dvd || '');
      formData.append('moldura_hasta', dados.moldura_hasta || '');
      formData.append('moldura_hasta_desc', dados.moldura_hasta_desc || '');
      formData.append('estado_carcaca_tampa', dados.estado_carcaca_tampa || '');
      formData.append('estado_dobradica', dados.estado_dobradica || '');
      formData.append('carregador', dados.carregador || '');
      formData.append('cabo_forca', dados.cabo_forca || '');
      formData.append('fonte', dados.fonte || '');
      formData.append('conector', dados.conector || '');
      formData.append('formatacao', dados.formatacao || '');
      formData.append('atualizacao_drivers', String(dados.atualizacao_drivers || false));
      formData.append('ativacao_office', String(dados.ativacao_office || false));
      formData.append('reparo_carcaca', String(dados.reparo_carcaca || false));
    }

    if (dados.categoria === 'Computador') {
      formData.append('nr_mmar', dados.nr_mmar || '');
      formData.append('senha', dados.senha || '');
      formData.append('equip_liga', dados.equip_liga || '');
      formData.append('chave_seletora', dados.chave_seletora || '');
      formData.append('fonte_funciona', dados.fonte_funciona || '');
      formData.append('fonte_impossivel_motivo', dados.fonte_impossivel_motivo || '');
      formData.append('apresenta_imagem', dados.apresenta_imagem || '');
      formData.append('cabo_forca', dados.cabo_forca || '');
      formData.append('carcaca_gabinete', dados.carcaca_gabinete || '');
      formData.append('tampa_lateral', dados.tampa_lateral || '');
      formData.append('formatacao', dados.formatacao || '');
      formData.append('atualizacao_drivers', String(dados.atualizacao_drivers || false));
      formData.append('ativacao_office', String(dados.ativacao_office || false));
    }

    // Fotos
    for (let i = 0; i < (dados.fotos || []).length; i++) {
      const uri = dados.fotos[i];
      formData.append('fotos[]', {
        uri,
        name: `foto_${i + 1}.jpg`,
        type: 'image/jpeg',
      });
    }

    const endpoint = ENDPOINTS[dados.categoria];

    const response = await fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'multipart/form-data' },
      body: formData,
    });

    const texto = await response.text();
    const json = JSON.parse(texto);
    return json;

  } catch (erro) {
    console.log('Erro detalhado:', erro.message);
    return {
      sucesso: false,
      mensagem: 'Erro de conexão. Verifique sua internet.',
    };
  }
}

export async function getConfigBanco(categoria) {
  try {
    const response = await fetch(`${CONFIG_GET}?categoria=${categoria}`);
    const json = await response.json();
    return json;
  } catch {
    return { sucesso: false };
  }
}

export async function postConfigBanco(dados) {
  try {
    const response = await fetch(CONFIG_POST, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(dados),
    });
    const json = await response.json();
    return json;
  } catch {
    return { sucesso: false };
  }
}