$(document).ready(function(){
    $.ajaxSetup({ cache: false });
    $('#search').keyup(function(){
        $('#result').html('');
        var searchField = $('#search').val();
        var expression = new RegExp(searchField, "i");
        $.getJSON('php/documentA/annuaire.json', function(data) {
            $.each(data, function(key, value){
                // On vérifie que les champs existent avant de faire .search()
                let role = value.role || '';
                let nom = value.nom || '';
                let prenom = value.prenom || '';
                let numero = value.numero || '';
                let appartenance = value.appartenance || '';
                if (
                    searchField.length > 0 &&
                    (
                        role.search(expression) !== -1 ||
                        nom.search(expression) !== -1 ||
                        prenom.search(expression) !== -1 ||
                        numero.search(expression) !== -1
                    )
                ) {
                    $('#result').append(
                        '<li>' + appartenance + ' - ' + role +
                        '<br/><span>' + nom + ' ' + prenom + ' - ' + numero + '</span></li><br/>'
                    );
                }
            });
        });
    });
});