{* "Templates" box on the design page: opens the template list below the boxes *}
<div class="zCol-3 padLR-10" zMob-1000="zCol-4" zMob-600="zCol-6">
    <div class="animation pointThis" role="button" tabindex="0"
        onclick="var p = document.getElementById('zTemplatesPanel'); p.style.display = p.style.display === 'none' ? '' : 'none'; if (p.style.display === '') p.scrollIntoView({ behavior: 'smooth', block: 'start' });">
        <div class="whiteBack rad-big pad-20 font-16 centerText">
            <i class="fa-solid fa-table-columns font-30 padB-10 gray2"></i>
            <h4 class="font-19 top-0 bottom-0 boldText">{zThis z="Templates"}</h4>
        </div>
    </div>
</div>
