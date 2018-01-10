// FIXME it's almost like this was coded as a C programmer.
function myinit()
{
  changepace();
  changemph();
  changeinterval();
}

function setTmill()
{
  element=document.getElementbyID("treadmill");
  element.innerHTML="hey";
}

function changepace()
{
  var minutes=document.getElementsByName('minutes')[0].value;
  var seconds=document.getElementsByName('seconds')[0].value;
  var mph = 3600/(parseFloat(minutes)*60+parseFloat(seconds));


  $('#outputMPH').val(mph.toFixed(2));
}

function changeinterval()
{
  var minutes=document.getElementsByName('intervalminutes')[0].value;
  var seconds=document.getElementsByName('intervalseconds')[0].value;
  var meters=document.getElementsByName('intervaldistance')[0].value;
  var mph = 3600/(parseFloat(minutes)*60+parseFloat(seconds))*parseFloat(meters)/1609.344;


  $('#outputIntervalMPH').val(mph.toFixed(2));
}

function changemph()
{
  var mph=document.getElementsByName('inputMPH')[0].value;
  var seconds = 36000/parseFloat(mph);
  var minutes = seconds / 60;
  seconds = seconds % 60;
  minutes = minutes.toFixed(0);
  seconds = seconds.toFixed(1);

  if(seconds >= 10)
  {
    $('#outputPace').val(minutes+':'+seconds);
  }
  else
  {
    $('#outputPace').val(minutes+':0'+seconds);
  }
}
