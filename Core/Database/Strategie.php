<?php

namespace Core\Database;

use Core\Model\Table;

class Strategie extends Table
{

    protected static $table = 'Tb_Strategie';

    public static function save($dateEntree,$designation,$butViseeStrategie,$objectifs,$descriptionStrategie,$planBudgetaire,$evalution,$communicationPlan,$communiquerPlan,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[designation] = ?,[butViseeStrategie] = ?,[objectifs] = ?,[descriptionStrategie] = ?,[planBudgetaire] = ?,[evalution] = ?,[communicationPlan] = ?,[communiquerPlan] = ? WHERE [idStrategie] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($designation),htmlentities($butViseeStrategie),htmlentities($objectifs),htmlentities($descriptionStrategie),htmlentities($planBudgetaire),htmlentities($evalution),htmlentities($communicationPlan),htmlentities($communiquerPlan),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[designation],[butViseeStrategie],[objectifs],[descriptionStrategie],[planBudgetaire],[evalution],[communicationPlan],[communiquerPlan]) VALUES (?,?,?,?,?,?,?,?,?) ';
            $param = array(htmlentities($dateEntree),htmlentities($designation),htmlentities($butViseeStrategie),htmlentities($objectifs),htmlentities($descriptionStrategie),htmlentities($planBudgetaire),htmlentities($evalution),htmlentities($communicationPlan),htmlentities($communiquerPlan));
            return self::query($sql, $param);
        }
    }
	
}