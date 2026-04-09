const stars = document.querySelectorAll(".rating span");
const input = document.getElementById("ratingInput");
stars.forEach(star => {
   star.addEventListener("click", function(){
       let value = this.dataset.value;
       input.value = value;
       stars.forEach(s => s.classList.remove("active"));
       for(let i = 0; i < value; i++){
           stars[i].classList.add("active");
       }
   });
});