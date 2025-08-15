
 var countDownDate = new Date("AUG 30, 2025 18:30:0").getTime();
 var x = setInterval(function() {
 var counter = document.querySelector("#countdown");
    var now = new Date().getTime();
  var distance = countDownDate - now;
  var days = Math.floor(distance / (1000 * 60 * 60 * 24));
  var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  var seconds = Math.floor((distance % (1000 * 60)) / 1000);

 counter.innerHTML = days + "days " + hours + "hours"
  + minutes + "minutes " + seconds + "seconds ";

  if (distance < 0) {
   clearInterval(x);
   counter.innerHTML = "YOU ARE LATE";
 }

}, 1000);






