import { initializeApp } from 'firebase/app';

import {
    getAuth,
    GoogleAuthProvider,
    signInWithEmailAndPassword,
    createUserWithEmailAndPassword,
    signInWithPopup,
    signInWithPhoneNumber,
    RecaptchaVerifier,
    sendPasswordResetEmail,
    signOut,
    onAuthStateChanged
} from 'firebase/auth';

const firebaseConfig = {
    apiKey: import.meta.env.VITE_FIREBASE_API_KEY,
    authDomain: "todosporum-4df76.firebaseapp.com",
    projectId: "todosporum-4df76",
    storageBucket: "todosporum-4df76.firebasestorage.app",
    messagingSenderId: "100942659421",
    appId: "1:100942659421:web:a53a138d89830e91fb32b4",
    measurementId: "G-TQ49CKBSQG"
};

const app = initializeApp(firebaseConfig);

export const auth = getAuth(app);

export const googleProvider = new GoogleAuthProvider();

export {
    signInWithEmailAndPassword,
    createUserWithEmailAndPassword,
    signInWithPopup,
    signInWithPhoneNumber,
    RecaptchaVerifier,
    sendPasswordResetEmail,
    signOut,
    onAuthStateChanged
};