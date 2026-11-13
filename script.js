const tabel = document.getElementsByClassName('table')[0];
const productPrice = document.getElementsByClassName('productPrice');
const productQuantity = document.getElementsByClassName('productQuantity');
const productTotalCost = document.getElementsByClassName('productTotalCost');
const totalCost = document.getElementById('totalCost');


function wijzigingAantal() {
    console.log('Aantal producten is gewijzigd');
}

tabel.addEventListener('change', wijzigingAantal);

function calculateSubtotal() {
    for (let i = 0; i < productPrice.length; i += 1) {
        const price = parseFloat(productPrice[i].textContent);
        const quantity = parseInt(productQuantity[i].value) || 0; // anders NaN 

        productTotalCost[i].textContent = (price * quantity).toFixed(2);
    }

}
tabel.addEventListener('change', calculateSubtotal);

function calculateTotal() {
    let total = 0
    for (let i = 0; i < productQuantity.length; i += 1) {
        total += Number(productTotalCost[i].textContent);
    }
    totalCost.textContent = total;

}

tabel.addEventListener('change', calculateTotal);