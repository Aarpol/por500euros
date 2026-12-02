// Configuración de Firebase (consola de Firebase → Configuración del proyecto →
// Tus apps → app web → "firebaseConfig"). Estos valores NO son secretos: identifican
// el proyecto y es normal que estén en el código público. Lo que protege los datos
// son las reglas de firestore.rules y los dominios autorizados de Authentication.
//
// Copia solo el contenido de las llaves { ... }: el archivo debe quedar como
// "export default { apiKey: ..., ... };", sin "const firebaseConfig =".
// Mientras apiKey esté vacío, la app funciona solo en modo local (sin inicio de sesión).
export default {
    apiKey: 'AIzaSyBjrVvQePZRSih2XCTbsBU0mOsVstq0ByU',
    authDomain: 'login-webraul.firebaseapp.com',
    projectId: 'login-webraul',
    storageBucket: 'login-webraul.firebasestorage.app',
    messagingSenderId: '170634777101',
    appId: '1:170634777101:web:6d2ce1fffe6decd977bb44',
    measurementId: 'G-CEDBCGDE1C',
};
