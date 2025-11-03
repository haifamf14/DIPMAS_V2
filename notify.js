/* Sound notification + popup helper */
function playDing(){
  const audio=new Audio("ding.mp3");
  audio.volume=0.6;
  audio.play();
}
function popupMessage(msg){
  const toast=document.createElement("div");
  toast.className="toast";
  toast.innerText=msg;
  document.body.appendChild(toast);
  playDing();
  setTimeout(()=>toast.remove(),5000);
}

/* Example use:
popupMessage("Your vehicle is parked for 3 hours. Fee: RM 1.00");
*/
