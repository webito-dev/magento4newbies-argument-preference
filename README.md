# Magento 4 newbies - Argument preference

Magento 4 newbies è una raccolta di video in lingua italiana dove Webito spiega come sviluppare in Magento2.
Questa repo in particolare è stata utilizzata durante la registrazione del video esplicativo dell'utilizzo dell'argument preference in Magento.

---


## Argomenti trattati nel video

Nel video viene spiegato il meccanismo dell'argument preference creando un nuovo comando console "echoTextCommand".
Lo scopo di questo comando è stampare a console una stringa di testo.
Inizialmente la stringa è un default specificato nel costruttore della classe "Webito\ArgumentPreferenceTest\Console\Command\EchoTextCommand" successivamente verrà sostituita da una stringa di testo iniettata tramite argument preference.

## Installazione

1. Puoi installare il modulo in un progetto Magento 2/Mage-OS tramite composer:
    ```
    composer config repositories.webito-dev vcs https://github.com/webito-dev/magento4newbies-argument-preference
    composer require webito-dev/magento4newbies-argument-preference
    ```
   Oppure copiando direttamente il contenuto di questa repository nella cartella app/code/Webito/ArgumentPreferenceTest del tuo progetto.


2. Abilita il modulo
    ```
    bin/magento module:enable Webito_ArgumentPreferenceTest
    bin/magento setup:upgrade
    ```


3. Compila la dependency injection di Magento
    ```
    bin/magento setup:di:compile
    ```

## A proposito di Webito e degli autori di Magento 4 newbies 

Davide Lunardon e Samuele Martini sono due sviluppatori fullstack web specializzati nella consulenza e-commerce con particolare verticalità nello sviluppo con Magento.
Con più di 20 anni di esperienza nel settore web e-commerce, dati dalla somma delle carriere dei due, Webito cerca di ridurre la curva di apprendimento legata allo sviluppo su Magento tramite la creazione di video youtube nella rubrica "Magento 4 newbies".
I due autori sono anche contributori per la piattaforma Mage-OS, mirror di Magento Opensource supportato da una vasta community che si prefigge come obiettivo l'evoluzione e la manutenzione dell'applicativo Magento.
