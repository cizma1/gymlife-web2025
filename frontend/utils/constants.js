if(typeof window.Constants === 'undefined') {
  window.Constants = {
      PROJECT_BASE_URL: "http://localhost/AdiCizmic/gymlife-web2025/backend/",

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