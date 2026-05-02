(: Q1 — Liste des membres :)
<membres>
{
  for $m in doc("club.xml")//membre
  let $cat := doc("club.xml")//categorie[@id = $m/@categorieRef]
  return
    <membre id="{$m/@id}">
      <nomComplet>{concat($m/prenom, " ", $m/nom)}</nomComplet>
      <email>{$m/email/text()}</email>
      <categorie>{$cat/@libelle/string()}</categorie>
    </membre>
}
</membres>
, (: <--- هذه الفارزة ضرورية جداً للفصل :)

(: Q2 — Liste des concours :)
<concours_liste>
{
  for $c in doc("club.xml")//concours
  let $cat := doc("club.xml")//categorie[@id = $c/@categorieRef]
  order by $c/@date ascending
  return
    <concours id="{$c/@id}">
      <titre>{$c/titre/text()}</titre>
      <date>{$c/@date/string()}</date>
      <coefficient>{$c/@coefficient/string()}</coefficient>
      <categorie>{$cat/@libelle/string()}</categorie>
    </concours>
}
</concours_liste>
, (: <--- فارزة أخرى هنا :)

(: Q3 — Calcul des scores :)
<scores_participants>
{
  for $c in doc("club.xml")//concours
  for $p in $c//participant
  let $m := doc("club.xml")//membre[@id = $p/@membreRef]
  let $score := round(($p/complexite + $p/tempsExecution) * $c/@coefficient, 2)
  return
    <resultat concours="{$c/titre}">
      <nom_participant>{concat($m/prenom, " ", $m/nom)}</nom_participant>
      <score_final>{$score}</score_final>
    </resultat>
}
</scores_participants>
, (: <--- فارزة أخرى هنا :)

(: Q4 — Vainqueur de chaque concours :)
<vainqueurs>
{
  for $c in doc("club.xml")//concours
  let $scores := for $p in $c//participant 
                 return ($p/complexite + $p/tempsExecution) * $c/@coefficient
  let $maxScore := max($scores)
  return
    <vainqueur_concours id="{$c/@id}">
      <titre>{$c/titre/text()}</titre>
      {
        for $p in $c//participant
        let $currentScore := ($p/complexite + $p/tempsExecution) * $c/@coefficient
        where $currentScore = $maxScore
        let $m := doc("club.xml")//membre[@id = $p/@membreRef]
        return 
          <gagnant>
            <nom>{$m/nom/text()}</nom>
            <prenom>{$m/prenom/text()}</prenom>
            <score>{$currentScore}</score>
          </gagnant>
      }
    </vainqueur_concours>
}
</vainqueurs>
, (: <--- فارزة أخيرة هنا :)

(: Q5 — Membres d'une catégorie :)
<membres_par_categorie>
{
  let $categorie_recherchee := "Sécurité Informatique"
  for $m in doc("club.xml")//membre
  let $cat := doc("club.xml")//categorie[@id = $m/@categorieRef]
  where $cat/@libelle = $categorie_recherchee
  order by $m/nom ascending, $m/prenom ascending
  return
    <membre>
      <nom>{$m/nom/text()}</nom>
      <prenom>{$m/prenom/text()}</prenom>
    </membre>
}
</membres_par_categorie>