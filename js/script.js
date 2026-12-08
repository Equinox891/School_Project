let Month = Number(document.getElementById("num_of_months").value);
let Group = document.getElementById("group_choice").value;
var ans = document.getElementById("answer");
var cena=0;
            if (Group === "gr. A") {
                cena =300;
            } else if(Group === "gr. B"){
               cena = 350;
            }else{
                cena=500;
            }
           
        function count( a, b) {
            return a * b * cena; 
        }
    const answerCena = count(Month, 1);
     ans.textContent = `${answerCena}`;