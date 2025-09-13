changePassBtn = document.getElementById("changePassBtn");
changePassForm = document.getElementById("changePassword");

changePassBtn.addEventListener("click", () => {
    changePassForm.style.display = "block";
    changePassBtn.style.display = "none";
})

editProfileBtn = document.getElementById("editProfileBtn");
editProfileForm = document.getElementById("editProfile");
profileInfo = document.getElementById("profileInfo");

editProfileBtn.addEventListener("click", () => {
    editProfileBtn.style.display = "none";
    editProfileForm.style.display = "block";
    profileInfo.style.display = "none";
})

editDeliveryBtn = document.getElementById("editDeliveryBtn");
editDeliveryForm = document.getElementById("editDelivery");
deliveryInfo = document.getElementById("deliveryInfo");

editDeliveryBtn.addEventListener("click", () => {
    editDeliveryBtn.style.display = "none";
    editDeliveryForm.style.display = "block";
    deliveryInfo.style.display = "none";
})

submitEditUserBtn = document.getElementById("submitEditUser");
userForm = document.getElementById("userForm");

submitEditUserBtn.addEventListener("click", () => {
    userForm.style.display = "none";
    submitEditUserBtn.style.display = "none";
})
