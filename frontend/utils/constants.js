if(typeof window.Constants === 'undefined') {
  window.Constants = {
      PROJECT_BASE_URL:
         location.hostname === "localhost" || location.hostname === "127.0.0.1"
            ? "http://localhost/AdiCizmic/gymlife-web2025/backend/"
            : "https://monkfish-app-lrctj.ondigitalocean.app/",

      ROLES: {
         ADMIN: "admin",
         USER: "user",
         TRAINER: "trainer"
      },

      API: {
         LOGIN: "auth/login",
         REGISTER: "auth/register"
      },
      
      STORAGE: {
         USER_TOKEN: "user_token",
         USER_DATA: "user_data"
      }
  };
}