$(document).ready(function() {

  //$("main#spapp > section").height($(document).height() - 60);

  var app = $.spapp({
    defaultView  : "#home_view",
    templateDir  : "./tpl/",
    pageNotFound : "error_404"
  });
  
  // define routes
  app.route({
    view: 'home_view',
    onCreate: function() { $("#home_view").append($.now()+': Written on create<br/>'); },
    onReady: function() { $("#home_view").append($.now()+': Written when ready<br/>'); },
    load: 'home.html'
  });
  app.route({view: 'about_us_view', load: 'about.html' });
  app.route({
    view: 'view_3', 
    onCreate: function() { $("#view_3").append("I'm the third view"); }
  });

  // run app
  app.run();

});
