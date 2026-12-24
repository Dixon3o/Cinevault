function showForm(formId){
    //koristimo da samo prikazemo form sa formId
    //tako sto za svaki form-box element skinemo active i onda za
    //formId dodamo active
    document.querySelectorAll(".form-box").forEach(form => form.classList.remove("active"));
    document.getElementById(formId).classList.add("active");
}