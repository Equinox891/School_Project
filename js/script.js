Poszuk = document.getElementById("InformationSearch");
SettingMenu = document.getElementById("Setting")
const Display_Btn=document.getElementsById("Open_Dialog_Window")
const modal = document.getElementById("modal")

Display_btn.addEventListener('click', ()=>{
modal.showModal();
})

let Month = document.getElementById("num_of_months");
let Group = document.getElementById("group_choice");
ans = document.getElementById("answer");
if (Group == "gr. A") {
        console.log("Alibaba");
} else {
                console.log("Nie Alibaba");
            }
            ans.innerHTML(Month, " ", Group);
        function count( a, b) {
            return a * b * Group; 
        }
      