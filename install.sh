#!/usr/bin/env bash

ENV_FILE=.env
if [ ! -f "$ENV_FILE" ]; then
    echo "$ENV_FILE-Datei existiert nicht! Bitte Datei anlegen!"
	exit 2
fi

source $ENV_FILE
if [ -z ${TYPO3_CONTEXT+x} ]; then echo "TYPO3_CONTEXT ist nicht gesetzt!"; exit 3; else echo "TYPO3_CONTEXT=$TYPO3_CONTEXT"; fi

case $TYPO3_CONTEXT in
	Prod*)
		echo ">> Live"
		echo ">>> Composer Install"
		php composer.phar install --no-dev
		echo ">>> NPM Install"
    cd packages/fp_base/Resources/Public/Yarn
    npm install
		;;
	Dev*|Test*)
		echo ">> Dev/Testing"
		echo ">>> Composer Install"
		php composer.phar install
		echo ">>> NPM Install"
    cd packages/fp_base/Resources/Public/Yarn
    npm install
		;;
	*)
		echo "TYPO3_CONTEXT nicht erkannt..."
		exit 1
		;;
esac