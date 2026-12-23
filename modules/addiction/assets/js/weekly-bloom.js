document.addEventListener("DOMContentLoaded", function () {

    const printButton = document.getElementById("bloomPrint");

    if (printButton) {
        printButton.addEventListener("click", function () {
            window.print();
        });
    }

});
