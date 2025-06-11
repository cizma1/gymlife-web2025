$(document).ready(function() {


  var app = $.spapp({pageNotFound : 'error_404'}); // initialize

  // define routes
  app.route({
    view: 'view_1', load: 'home.html',
  });
  app.route({view: 'view_2', load: 'about.html' });
  app.route({view: 'view_3', load: 'classes.html' });
  app.route({view: 'view_4', load: 'our_team.html' });
  app.route({view: 'view_5', load: 'service.html' });
  app.route({view: 'view_6', load: 'contact_us.html' });
  app.route({view: 'view_7', load: 'class_timetabel.html' });
  app.route({view: 'view_8', load: 'bmi_calculator.html' });
  app.route({view: 'view_9', load: 'our_blog.html' });
  app.route({view: 'view_10', load: 'logreg.html' });
  app.route({view: 'view_11', load: 'our_gallery.html' });
  app.route({view: 'view_12', load: 'error404.html' });
  // run app
  app.run();

});
