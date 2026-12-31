//This code executes on every keystroke (searching for a book)
const search = document.querySelector("#search");
search.addEventListener("input", function(){

    const host = document.location.host + "/includes";
    const url = `includes/db.php?action=searchForBooks&key=${encodeURIComponent(search.value)}`;
    var xhr = new XMLHttpRequest();
    xhr.open("get", url, true);

    xhr.onload= function(){
        const booksId = document.getElementById('books');
        const responseLabel = document.getElementById('found').innerText = 
            "Nous avons trouvé:";
        if (this.status == 200 && this.readyState == 4){
            const books = JSON.parse(this.responseText);
            booksId.innerHTML = '';
            for (const book of books.data)
                booksId.innerHTML += `
                    <div class="col-md-4">
                        <div class="card mb-2 text-light ">
                            <div class="card-body bg-secondary text-center">
                                <div class="h3 mb-3">
                                    <i class="bi bi-book-half"></i>
                                </div>
                                <h5 class="card-title mb-3">
                                    ${book['titre']}
                                </h5>
                                <p class="card-text">
                                    ${book['nb_disponibles']>0? "disponible": "non disponible"> 0}<br>    
                                    ${book['couverture']=="soft "? "soft ": "hard "} cover<br>
                                    ${book['auteur']} <br>
                                    ${book['nom']}
                                </p>
                            </div>    
                        </div>
                    </div>`
        }
    }
    xhr.send();
});

//This displays 6 recent books by default @ every page refresh or loading.
$(document).ready(function(){
    $.ajax({
        type:'GET',
        url:'includes/db.php',
        dataType: 'json',
        data: {
            action: 'getLastAddedBooks',
        },
        success: function(response){
            if (response.status === 'success'){
                $('#books').html('');
                for(book of response.data)
                    $('#books').append(`
                        <div class="col-md-4">
                            <div class="card mb-2 text-light ">
                                <div class="card-body bg-secondary text-center">
                                    <div class="h3 mb-3">
                                        <i class="bi bi-book-half"></i>
                                    </div>
                                    <h5 class="card-title mb-3">
                                        ${book.titre}
                                    </h5>
                                    <p class="card-text">
                                        ${book.nb_disponibles>0? "disponible": "non disponible"> 0}<br>    
                                        ${book.couverture=="soft "? "soft ": "hard "} cover<br>
                                        ${book.auteur} <br>
                                        ${book.nom}
                                    </p>
                                </div>    
                            </div>
                        </div>
                        `)
            }
            else 
                console.error(response);
        },
        error: function(xhr, status, error){
            console.log('not ok', error);
        }
    })
});
