import AsyncStorage from '@react-native-async-storage/async-storage';
import {
  MARCAS as M_IMP, MODELOS as MOD_IMP, DEFEITOS as D_IMP,
  VERIFICACAO_PADRAO as VP_IMP, ACESSORIOS as AC_IMP,
} from '../data/impressoras';
import {
  MARCAS as M_NOT, MODELOS as MOD_NOT, DEFEITOS as D_NOT,
} from '../data/notebook';
import {
  MARCAS as M_COM, MODELOS as MOD_COM, DEFEITOS as D_COM,
} from '../data/computador';

const CHAVES = {
  Impressoras: 'config_impressoras',
  Notebook:    'config_notebook',
  Computador:  'config_computador',
};

const DEFAULTS = {
  Impressoras: {
    marcas: M_IMP,
    modelos: MOD_IMP,
    defeitos: D_IMP,
    verificacaoPadrao: VP_IMP,
    acessorios: AC_IMP,
  },
  Notebook: {
    marcas: M_NOT,
    modelos: MOD_NOT,
    defeitos: D_NOT,
    verificacaoPadrao: [],
    acessorios: [],
  },
  Computador: {
    marcas: M_COM,
    modelos: MOD_COM,
    defeitos: D_COM,
    verificacaoPadrao: [],
    acessorios: [],
  },
};

export async function getConfig(categoria) {
  try {
    const json = await AsyncStorage.getItem(CHAVES[categoria]);
    return json ? JSON.parse(json) : DEFAULTS[categoria];
  } catch {
    return DEFAULTS[categoria];
  }
}

export async function salvarConfig(categoria, config) {
  try {
    await AsyncStorage.setItem(CHAVES[categoria], JSON.stringify(config));
    return true;
  } catch {
    return false;
  }
}