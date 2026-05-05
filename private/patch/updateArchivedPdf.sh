#!/bin/bash
###############################################################################################
# Mise à jour de flag "archives" à 0 dans la table "PDF" pour les pdfs ayant ce flag différent.
###############################################################################################
clear
# Constantes
DB_USER=dieu
DB_PASSWORD=ueid
declare -A DB=(["di"]="10.80.31.10" ["ae"]="10.80.31.11" ["ne"]="10.80.31.11" ["me"]="10.80.31.11")

# Pour chaque site
for siteName in ${!DB[*]}
do
    echo "Debut mise a jour de $siteName"

    # On récupère le HOST.
    DB_HOST=${DB[$siteName]};

    # Création de la table temporaire
    QUERY_CREATE_TABLE="CREATE TABLE IF NOT EXISTS $siteName.temp_PdfArchived (
                            idRegroup int(11) NOT NULL,
                            companyId int(11) NOT NULL,
                            nbDistinctArchived int(11) NOT NULL,
                            PRIMARY KEY (idRegroup,companyId)
                        ) ENGINE=InnoDB DEFAULT CHARSET=latin1;
                       "

    echo "Creation de la table temporaire"
    mysql -u$DB_USER -p$DB_PASSWORD -h$DB_HOST --batch -N -e "$QUERY_CREATE_TABLE";

    # Importation des donnees dans la table temporaire
    QUERY_INSERT_DATAS="INSERT INTO
                            $siteName.temp_PdfArchived
                        SELECT
                            IDRegroup,
                            IDSociete,
                            COUNT(DISTINCT archived) as nbDistinctArchived
                        FROM $siteName.PDF
                        WHERE
                            PDFStatus = 'OK'
                        GROUP BY IDSociete, IDRegroup
                        HAVING nbDistinctArchived > 1;"

    echo "Importation des donnees dans la table temporaire"
    mysql -u$DB_USER -p$DB_PASSWORD -h$DB_HOST --batch -N -e "$QUERY_INSERT_DATAS";

    # Traitement des datas
    QUERY_UPDATE_DATAS="UPDATE
                            $siteName.PDF pdf
                        INNER JOIN
                            $siteName.temp_PdfArchived tpdf
                        ON
                            tpdf.companyId = pdf.IDSociete AND tpdf.idRegroup = pdf.IDRegroup
                        SET
                            archived = 0;"

    echo "Traitement des datas"
    mysql -u$DB_USER -p$DB_PASSWORD -h$DB_HOST --batch -N -e "$QUERY_UPDATE_DATAS";

    # Suppression de la table temporaire
    QUERY_DROP_TABLE="DROP TABLE IF EXISTS $siteName.temp_PdfArchived;"

    echo "Suppression de la table temporaire"
    mysql -u$DB_USER -p$DB_PASSWORD -h$DB_HOST --batch -N -e "$QUERY_DROP_TABLE";

    echo "Fin mise a jour de $siteName"
done;
