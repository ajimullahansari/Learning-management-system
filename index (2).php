// Quiz Timer Logic
function startQuizTimer(durationInMinutes, displayElementId, formId) {
  let timer = durationInMinutes * 60;
  const display = document.getElementById(displayElementId);

  const interval = setInterval(function () {
    let minutes = parseInt(timer / 60, 10);
    let seconds = parseInt(timer % 60, 10);

    minutes = minutes < 10 ? "0" + minutes : minutes;
    seconds = seconds < 10 ? "0" + seconds : seconds;

    if (display) {
      display.textContent = minutes + ":" + seconds;
    }

    if (--timer < 0) {
      clearInterval(interval);
      alert("Time is up! Your quiz answers will now be submitted automatically.");
      const quizForm = document.getElementById(formId);
      if (quizForm) {
        quizForm.submit();
      }
    }
  }, 1000);
}