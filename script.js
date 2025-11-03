/* --- Shared Dashboard Logic --- */
const roleParam = new URLSearchParams(window.location.search).get("role");
const slotContainer = document.getElementById("slotOverview");
const adminPanel = document.getElementById("adminPanel");
const bookingSection = document.getElementById("bookingSection");
const logoutBtn = document.getElementById("logoutBtn");

/* --- 8 Slot IDs --- */
const SLOTS = ["A001","A002","A003","A004","B001","B002","B003","B004"];

/* --- Display role sections --- */
if(roleParam==="user"){ bookingSection.classList.remove("hidden"); }
else{ adminPanel.classList.remove("hidden"); logoutBtn.classList.remove("hidden"); }

/* --- Render Slots --- */
function renderSlots(data){
  slotContainer.innerHTML="";
  SLOTS.forEach(id=>{
    const slotData = data.find(x=>x.slot_id===id);
    const status = slotData ? slotData.status.toLowerCase() : "free";
    const fee = slotData ? slotData.fee || 0 : 0;
    const div=document.createElement("div");
    div.className=`slot ${status}`;
    div.innerHTML=`<h3>${id}</h3><p>${status.toUpperCase()}</p><small>RM ${fee}</small>`;
    slotContainer.appendChild(div);
  });
}

/* --- Fetch data --- */
async function loadData(){
  const res = await fetch("get_data.php");
  const data = await res.json();
  renderSlots(data);

  if(roleParam!=="user"){ renderAdmin(data); }
}

/* --- Admin Table --- */
function renderAdmin(data){
  const tbody=document.querySelector("#adminTable tbody");
  if(!tbody) return;
  tbody.innerHTML="";
  data.forEach(d=>{
    const tr=document.createElement("tr");
    tr.innerHTML=`
      <td>${d.slot_id}</td>
      <td>${d.plate_number||"-"}</td>
      <td>${d.status}</td>
      <td>${d.duration||0}</td>
      <td>${d.fee||0}</td>
      <td>${d.entry_time||"-"}</td>
      <td>${d.exit_time||"-"}</td>`;
    tbody.appendChild(tr);
  });
}

/* --- Booking --- */
const bookingForm=document.getElementById("bookingForm");
if(bookingForm){
  bookingForm.addEventListener("submit",async e=>{
    e.preventDefault();
    const formData=new FormData(e.target);
    const res=await fetch("book_slot.php",{method:"POST",body:formData});
    const msg=await res.text();
    document.getElementById("bookMsg").textContent=msg;
    loadData();
  });
}

/* --- Real-time popup --- */
let lastCount=0;
async function checkForNewBookings(){
  const res = await fetch("get_data.php");
  const data = await res.json();
  if(data.length>lastCount){
    showToast("🔔 New booking detected!");
  }
  lastCount=data.length;
}
function showToast(msg){
  const toast=document.createElement("div");
  toast.className="toast";
  toast.textContent=msg;
  document.body.appendChild(toast);
  setTimeout(()=>toast.remove(),4000);
}
function sendGate(cmd){
  fetch("gate_control.php",{
    method:"POST",
    headers:{"Content-Type":"application/x-www-form-urlencoded"},
    body:"action="+cmd
  }).then(r=>r.text()).then(alert);
}

/* --- Loop updates --- */
setInterval(loadData,5000);
setInterval(checkForNewBookings,7000);
loadData();
