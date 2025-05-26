var UserService = {
  init: function () {
    var token = localStorage.getItem("user_token");
    if (token && token !== undefined) {
      window.location.replace("index.html");
    }

    // Login form submit handler
    document.querySelector(".sign-in form").addEventListener("submit", function (e) {
      e.preventDefault();
      var entity = {
        email: document.getElementById("logEmail").value,
        password: document.getElementById("logPassword").value,
      };
      UserService.login(entity);
    });

    // Register form submit handler
    document.querySelector(".sign-up form").addEventListener("submit", function (e) {
      e.preventDefault();
      var entity = {
        name: document.getElementById("regName").value,
        email: document.getElementById("regEmail").value,
        password: document.getElementById("regPassword").value,
      };
      UserService.register(entity);
    });
  },

  login: function (entity) {
    $.ajax({
      url: Constants.PROJECT_BASE_URL + "auth/login",
      type: "POST",
      data: JSON.stringify(entity),
      contentType: "application/json",
      dataType: "json",
      success: function (result) {
        console.log(result);
        localStorage.setItem("user_token", result.data.token);
        window.location.replace("index.html");
      },
      error: function (XMLHttpRequest, textStatus, errorThrown) {
        toastr.error(XMLHttpRequest?.responseText ? XMLHttpRequest.responseText : "Error");
      },
    });
  },

  register: function (entity) {
    $.ajax({
      url: Constants.PROJECT_BASE_URL + "users/register",
      type: "POST",
      data: JSON.stringify(entity),
      contentType: "application/json",
      dataType: "json",
      success: function (result) {
        toastr.success("Registration successful! Please log in.");
        // Switch to login form panel after successful registration
        const container = document.getElementById("container");
        container.classList.remove("active");
      },
      error: function (XMLHttpRequest) {
        toastr.error(XMLHttpRequest?.responseText ? XMLHttpRequest.responseText : "Registration error.");
      },
    });
  },

  logout: function () {
    localStorage.clear();
    window.location.replace("login.html");
  },

  generateMenuItems: function () {
    const token = localStorage.getItem("user_token");
    if (!token) {
      window.location.replace("login.html");
      return;
    }

    const user = Utils.parseJwt(token)?.user;

    if (user && user.role) {
      let nav = "";
      let main = "";
      switch (user.role) {
        case Constants.ROLES.USER:
          nav =
            '<li class="nav-item mx-0 mx-lg-1">' +
            '<a class="nav-link py-3 px-0 px-lg-3 rounded" href="#members">Members</a>' +
            "</li>" +
            '<li class="nav-item mx-0 mx-lg-1">' +
            '<a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="#highcharts">Highcharts</a>' +
            "</li>" +
            '<li class="nav-item mx-0 mx-lg-1">' +
            '<a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="#forms">Forms</a>' +
            "</li>" +
            "<li>" +
            '<button class="btn btn-primary" onclick="UserService.logout()">Logout</button>' +
            "</li>";
          $("#tabs").html(nav);
          main =
            '<section id="highcharts"></section>' +
            '<section id="forms"></section>' +
            '<section id="view_more"></section>' +
            '<section id="members" data-load="members.html"></section>';
          $("#spapp").html(main);
          break;

        case Constants.ROLES.ADMIN:
          nav =
            '<li class="nav-item mx-0 mx-lg-1">' +
            '<a class="nav-link py-3 px-0 px-lg-3 rounded" href="#members">Members</a>' +
            "</li>" +
            '<li class="nav-item mx-0 mx-lg-1">' +
            '<a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="#highcharts">Highcharts</a>' +
            "</li>" +
            '<li class="nav-item mx-0 mx-lg-1">' +
            '<a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="#forms">Forms</a>' +
            "</li>" +
            '<li class="nav-item mx-0 mx-lg-1">' +
            '<a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="#admin-forms">Admin Forms</a>' +
            "</li>" +
            "<li>" +
            '<button class="btn btn-primary" onclick="UserService.logout()">Logout</button>' +
            "</li>";
          $("#tabs").html(nav);
          main =
            '<section id="highcharts"></section>' +
            '<section id="forms"></section>' +
            '<section id="admin-forms"></section>' +
            '<section id="view_more"></section>' +
            '<section id="members" data-load="members.html"></section>';
          $("#spapp").html(main);
          break;

        case Constants.ROLES.TRAINER:
          nav =
            '<li class="nav-item mx-0 mx-lg-1">' +
            '<a class="nav-link py-3 px-0 px-lg-3 rounded" href="#members">Members</a>' +
            "</li>" +
            '<li class="nav-item mx-0 mx-lg-1">' +
            '<a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="#training-schedule">Training Schedule</a>' +
            "</li>" +
            "<li>" +
            '<button class="btn btn-primary" onclick="UserService.logout()">Logout</button>' +
            "</li>";
          $("#tabs").html(nav);
          main =
            '<section id="members" data-load="members.html"></section>' +
            '<section id="training-schedule"></section>';
          $("#spapp").html(main);
          break;

        default:
          $("#tabs").html(nav);
          $("#spapp").html(main);
      }
    } else {
      window.location.replace("login.html");
    }
  },
};

UserService.init();