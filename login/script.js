var contador = 0;

function clicar(){
    contador++;

    if (contador == 1) {
        alert("No login use:\nUsuário: user \nSenha: 2020");
    }

    else if (contador == 2) {
        alert("No login use:\nUsuário: user \nSenha: 2020");
    }

    else if (contador == 3) {
        alert("No login use:\nUsuário: user \nSenha: 2020");
    }


    else{
        document.getElementById("btn").disabled = true;
    }
}
