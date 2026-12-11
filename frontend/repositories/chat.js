import { getApps, initializeApp } from 'firebase/app';
import { getFirestore } from 'firebase/firestore';

const config = {
  apiKey: process.env.VUE_APP_CHAT_API_KEY,
  projectId: process.env.VUE_APP_CHAT_PROJECT_ID,
  appId: process.env.VUE_APP_CHAT_APP_ID,
  authDomain: process.env.VUE_APP_CHAT_AUTH_DOMAIN
};
const ready = Boolean(config.projectId && config.apiKey && config.appId);
const app = ready && (getApps().find(entry => entry.name === 'silky-marketplace') || initializeApp(config,'silky-marketplace'));
export const chatDatabase = app ? getFirestore(app) : null;
