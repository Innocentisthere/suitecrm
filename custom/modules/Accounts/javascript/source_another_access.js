$(document).ready(function() {
toggleSourceAnother();

$('#source').change(function() {
    toggleSourceAnother();
})
});

function toggleSourceAnother() {
    var currentSource = $('#source').val()
    var currentAction = action_sugar_grp1; 
    let sourceAnotherContainer;

    if (currentAction === 'EditView') {
        sourceAnotherContainer = $('#source_another').closest('.edit-view-row-item');
    }
    else if (currentAction === 'DetailView') {
        sourceAnotherContainer = $('#source_another').closest('.detail-view-row-item');
    }
    else {
        throw new Error("Неизвестный тип экрана (action): " + currentAction);
    }
    

    if (currentSource === 'another') {
        sourceAnotherContainer.show();
    }
    else {
        $('#source_another').val('');
        sourceAnotherContainer.hide();
    }
};
