<?php
    require_once "./vendor/autoload.php";
    use RPG\Characters\BattleCharacter;

    $perso = new BattleCharacter("Arkhan", "Seleth", "Paladin", 80);
    $persoStats = $perso->getStats();
    $persoStatRate = $perso->getStatRate();
    $enemy = new BattleCharacter("Méchant", "Gobelin", "Ninja",80);
    $enemyStats = $enemy->getStats();
    $enemyStatRate = $enemy->getStatRate();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche personnage</title>
</head>
<body>
    <h1>Fiche de personnage</h1>
    <h2><?= $perso->getName() ?></h2>
    <table style="border: 1px solid black; border-collapse: collapse;">
        <thead style="border: 1px solid black;">
            <td style="border: 1px solid black; width: 5%;">Race</td>
            <td style="border: 1px solid black; width: 5%;">Job</td>
            <td style="border: 1px solid black; width: 5%;">Level</td>
            <td style="border: 1px solid black; width: 5%;">HP</td>
            <td style="border: 1px solid black; width: 5%;">Atk</td>
            <td style="border: 1px solid black; width: 5%;">Def</td>
            <td style="border: 1px solid black; width: 5%;">Matk</td>
            <td style="border: 1px solid black; width: 5%;">Mdef</td>
            <td style="border: 1px solid black; width: 5%;">Speed</td>
            <td style="border: 1px solid black; width: 5%;">STR</td>
            <td style="border: 1px solid black; width: 5%;">DEX</td>
            <td style="border: 1px solid black; width: 5%;">CON</td>
            <td style="border: 1px solid black; width: 5%;">INT</td>
            <td style="border: 1px solid black; width: 5%;">WIS</td>
            <td style="border: 1px solid black; width: 5%;">CHA</td>
        </thead>
        <tbody style="border: 1px solid black;">
            <tr>
                <td style="border: 1px solid black; width: 5%;"><?= $perso->getRace()->getName() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $perso->getJob()->getName() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $perso->getLevel() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $perso->getHp() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $perso->getAtk() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $perso->getDef() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $perso->getMatk() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $perso->getMdef() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $perso->getSpeed() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $persoStats["str"] ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $persoStats["dex"] ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $persoStats["con"] ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $persoStats["int"] ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $persoStats["wis"] ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $persoStats["cha"] ?></td>
            </tr>
        </tbody>
    </table>

    <h1>Fiche de l'ennemi</h1>
    <h2><?= $enemy->getName() ?></h2>
    <table style="border: 1px solid black; border-collapse: collapse;">
        <thead style="border: 1px solid black;">
            <td style="border: 1px solid black; width: 5%;">Race</td>
            <td style="border: 1px solid black; width: 5%;">Job</td>
            <td style="border: 1px solid black; width: 5%;">Level</td>
            <td style="border: 1px solid black; width: 5%;">HP</td>
            <td style="border: 1px solid black; width: 5%;">Atk</td>
            <td style="border: 1px solid black; width: 5%;">Def</td>
            <td style="border: 1px solid black; width: 5%;">Matk</td>
            <td style="border: 1px solid black; width: 5%;">Mdef</td>
            <td style="border: 1px solid black; width: 5%;">Speed</td>
            <td style="border: 1px solid black; width: 5%;">STR</td>
            <td style="border: 1px solid black; width: 5%;">DEX</td>
            <td style="border: 1px solid black; width: 5%;">CON</td>
            <td style="border: 1px solid black; width: 5%;">INT</td>
            <td style="border: 1px solid black; width: 5%;">WIS</td>
            <td style="border: 1px solid black; width: 5%;">CHA</td>
        </thead>
        <tbody style="border: 1px solid black;">
            <tr>
                <td style="border: 1px solid black; width: 5%;"><?= $enemy->getRace()->getName() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $enemy->getJob()->getName() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $enemy->getLevel() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $enemy->getHp() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $enemy->getAtk() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $enemy->getDef() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $enemy->getMatk() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $enemy->getMdef() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $enemy->getSpeed() ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $enemyStats["str"] ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $enemyStats["dex"] ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $enemyStats["con"] ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $enemyStats["int"] ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $enemyStats["wis"] ?></td>
                <td style="border: 1px solid black; width: 5%;"><?= $enemyStats["cha"] ?></td>
            </tr>
        </tbody>
    </table>

    <p>En combat, <?= $perso->getName() ?> infligerait <?= $perso->attack($enemy) ?> damage à <?= $enemy->getName() ?> avec une attaque normale sans bonus.</p>
    <p>En combat, <?= $enemy->getName() ?> infligerait <?= $enemy->attack($perso) ?> damage à <?= $perso->getName() ?> avec un sort moyen sans bonus.</p>
    
            <h2>Detailed stats Perso:</h2>
            <p>HP: <?= $perso->getRace()->getBaseHP() ." (race) + ". $perso->getJob()->getHpGrowth() ." (job) x ". $perso->getEffectiveLevel() ." + ". $persoStats["con"] ." (con)x5" ?></p>
            <p>Atk: <?= $perso->getRace()->getBaseAtk() ." (race) + ". $perso->getJob()->getAtkGrowth() ." (job) x ". $perso->getEffectiveLevel() ." + ". $persoStats["str"] ." (str)x3 + ". $perso->getMainHand()->getAtk() ." (Weapon)" ?></p>
            <p>Def: <?= $perso->getRace()->getBaseDef() ." (race) + ". $perso->getJob()->getDefGrowth() ." (job) x ". $perso->getEffectiveLevel() ." + ". $persoStats["con"] ." (con)x3" ?></p>
            <p>Matk: <?= $perso->getRace()->getBaseMatk() ." (race) + ". $perso->getJob()->getMatkGrowth() ." (job) x ". $perso->getEffectiveLevel() ." + ". $persoStats["int"] ." (int)x4 + ". $perso->getMainHand()->getMatk() ." (Weapon)" ?></p>
            <p>Mdef: <?= $perso->getRace()->getBaseMdef() ." (race) + ". $perso->getJob()->getMdefGrowth() ." (job) x ". $perso->getEffectiveLevel() ." + ". $persoStats["wis"] ." (wis)x5" ?></p>
            <p>speed: <?= $perso->getRace()->getBaseSpeed() ." (race) + ". $perso->getJob()->getSpeedGrowth() ." (job) x ". $perso->getEffectiveLevel() ." + ". $persoStats["dex"] ." (dex)x5" ?></p>
            <p>str: <?= $perso->getRace()->getBaseStr() ." (race base) + ". $perso->getRace()->getStrGrowth() ." (race growth) + ". $perso->getJob()->getStrGrowth() ." (job growth) x ". $perso->getEffectiveLevel() .")"?></p>
            <p>str growth rate: <?= $persoStatRate["str"] ?></p>
            <p>dex: <?= $perso->getRace()->getBaseDex() ." (race base) + ". $perso->getRace()->getDexGrowth() ." (race growth) + ". $perso->getJob()->getDexGrowth() ." (job growth) x ". $perso->getEffectiveLevel() .")"?></p>
            <p>dex growth rate: <?= $persoStatRate["dex"] ?></p>
            <p>con: <?= $perso->getRace()->getBasecon() ." (race base) + ". $perso->getRace()->getconGrowth() ." (race growth) + ". $perso->getJob()->getConGrowth() ." (job growth) x ". $perso->getEffectiveLevel() .")"?></p>
            <p>con growth rate: <?= $persoStatRate["con"] ?></p>
            <p>int: <?= $perso->getRace()->getBaseInt() ." (race base) + ". $perso->getRace()->getIntGrowth() ." (race growth) + ". $perso->getJob()->getIntGrowth() ." (job growth) x ". $perso->getEffectiveLevel() .")"?></p>
            <p>int growth rate: <?= $persoStatRate["int"] ?></p>
            <p>wis: <?= $perso->getRace()->getBaseWis() ." (race base) + ". $perso->getRace()->getWisGrowth() ." (race growth) + ". $perso->getJob()->getWisGrowth() ." (job growth) x ". $perso->getEffectiveLevel() .")"?></p>
            <p>wis growth rate: <?= $persoStatRate["wis"] ?></p>
            <p>cha: <?= $perso->getRace()->getBaseCha() ." (race base) + ". $perso->getRace()->getChaGrowth() ." (race growth) + ". $perso->getJob()->getChaGrowth() ." (job growth) x ". $perso->getEffectiveLevel() .")"?></p>
            <p>cha growth rate: <?= $persoStatRate["cha"] ?></p>
             <h2>Detailed stats enemy:</h2>
            <p>HP: <?= $enemy->getRace()->getBaseHP() ." (race) + ". $enemy->getJob()->getHpGrowth() ." (job) x ". $enemy->getEffectiveLevel() ." + ". $enemyStats["con"] ." (con)x5" ?></p>
            <p>Atk: <?= $enemy->getRace()->getBaseAtk() ." (race) + ". $enemy->getJob()->getAtkGrowth() ." (job) x ". $enemy->getEffectiveLevel() ." + ". $enemyStats["dex"] ." (dex)x4 + ". $enemy->getMainHand()->getAtk() ." (Weapon)" ?></p>
            <p>Def: <?= $enemy->getRace()->getBaseDef() ." (race) + ". $enemy->getJob()->getDefGrowth() ." (job) x ". $enemy->getEffectiveLevel() ." + ". $enemyStats["con"] ." (con)x3" ?></p>
            <p>Matk: <?= $enemy->getRace()->getBaseMatk() ." (race) + ". $enemy->getJob()->getMatkGrowth() ." (job) x ". $enemy->getEffectiveLevel() ." + ". $enemyStats["int"] ." (int)x4 + ". $enemy->getMainHand()->getMatk() ." (Weapon)" ?></p>
            <p>Mdef: <?= $enemy->getRace()->getBaseMdef() ." (race) + ". $enemy->getJob()->getMdefGrowth() ." (job) x ". $enemy->getEffectiveLevel() ." + ". $enemyStats["wis"] ." (wis)x5" ?></p>
            <p>speed: <?= $enemy->getRace()->getBaseSpeed() ." (race) + ". $enemy->getJob()->getSpeedGrowth() ." (job) x ". $enemy->getEffectiveLevel() ." + ". $enemyStats["dex"] ." (dex)x5" ?></p>
            <p>str: <?= $enemy->getRace()->getBaseStr() ." (race base) + ". $enemy->getRace()->getStrGrowth() ." (race growth) + ". $enemy->getJob()->getStrGrowth() ." (job growth) x ". $enemy->getEffectiveLevel() .")"?></p>
            <p>str growth rate: <?= $enemyStatRate["str"] ?></p>
            <p>dex: <?= $enemy->getRace()->getBaseDex() ." (race base) + ". $enemy->getRace()->getDexGrowth() ." (race growth) + ". $enemy->getJob()->getDexGrowth() ." (job growth) x ". $enemy->getEffectiveLevel() .")"?></p>
            <p>dex growth rate: <?= $enemyStatRate["dex"] ?></p>
            <p>con: <?= $enemy->getRace()->getBasecon() ." (race base) + ". $enemy->getRace()->getconGrowth() ." (race growth) + ". $enemy->getJob()->getConGrowth() ." (job growth) x ". $enemy->getEffectiveLevel() .")"?></p>
            <p>con growth rate: <?= $enemyStatRate["con"] ?></p>
            <p>int: <?= $enemy->getRace()->getBaseInt() ." (race base) + ". $enemy->getRace()->getIntGrowth() ." (race growth) + ". $enemy->getJob()->getIntGrowth() ." (job growth) x ". $enemy->getEffectiveLevel() .")"?></p>
            <p>int growth rate: <?= $enemyStatRate["int"] ?></p>
            <p>wis: <?= $enemy->getRace()->getBaseWis() ." (race base) + ". $enemy->getRace()->getWisGrowth() ." (race growth) + ". $enemy->getJob()->getWisGrowth() ." (job growth) x ". $enemy->getEffectiveLevel() .")"?></p>
            <p>wis growth rate: <?= $enemyStatRate["wis"] ?></p>
            <p>cha: <?= $enemy->getRace()->getBaseCha() ." (race base) + ". $enemy->getRace()->getChaGrowth() ." (race growth) + ". $enemy->getJob()->getChaGrowth() ." (job growth) x ". $enemy->getEffectiveLevel() .")"?></p>
            <p>cha growth rate: <?= $enemyStatRate["cha"] ?></p>
            
</body>
</html>