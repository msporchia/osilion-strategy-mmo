<?php
class Avatar
{
  const FEMALE = 'female';
  const MALE = 'male';
  const BOTH = 'both';
  
  public static $item = array();
  public static $types = array();
  
  public static function init()
  {
    self::$item = array();
    self::$item[self::FEMALE] = array();
    self::$item[self::MALE] = array();
    self::$item[self::BOTH] = array();
  }
  public static function typeAdd($sex,$name,$unequip = false)
  {
    if (!is_array($name)) $name = array($name);
    foreach ($name as $nome)
    {
      $type = array();
      $type['name'] = $nome;
      $type['unequip'] = $unequip;
      $type['thumb'] = 'type_'.$sex.'/'.$nome;
      self::$types[$sex][$nome] = $type;      
    } 
  }
  
  public static function itemAdd($sex,$fold,$items,$pos,$type,$diamanti = 0)
  {
    if (!is_array($items)) $items = array($items);
    if (!is_array($pos)) $pos = array($pos);
    foreach ((array)$items as $it)
    {
      $item = array();
      $exp = explode('_',$it);
      $lvl = array_shift($exp);
      $item['name'] = implode('_',$exp);
      $item['img'][] = array('lvl' => $lvl,'path' => $fold.'/'.$it);
      $item['thumb'] = 'thumb_'.$fold.'/'.$item['name'];
      $item['diamanti'] = $diamanti;
      $item['pos'] = $pos;
      $item['type'] = $type;
      $item['unequip'] = self::unequip($sex, $type);
      self::$item[$sex][$item['name']] = $item;
    }
  }
  
  public static function getItem($sex)
  {
    if ($sex == self::MALE)
      return array_merge(self::$item[self::MALE],self::$item[self::BOTH]);
    elseif ($sex == self::FEMALE)
      return array_merge(self::$item[self::FEMALE],self::$item[self::BOTH]);
  }
  
  public static function getTypes($sex)
  {
    return self::$types[$sex];
  }
  
  public static function unequip($sex,$type)
  {
    if (self::$types[$sex][$type]['unequip'])
      return true;
    elseif (self::$types[self::BOTH][$type]['unequip'])
      return true;
    else
      return false;
  }
  
  public static function getThumb($sex,$type)
  {
    $thumb = array();
    if ($type == 'sex')
    {
      $it = array();
      $it['sex'] = self::MALE;
      $it['thumb'] = 'thumb_sex/male';
      $thumb[] = $it;  
      
      $it = array();
      $it['sex'] = self::FEMALE;
      $it['thumb'] = 'thumb_sex/female';
      $thumb[] = $it;
      
      return $thumb;
    }
    
    $item = self::getItem($sex);
    foreach ((array)$item as $it)
      if ($it['type'] == $type)
        $thumb[] = $it;
    return $thumb;
  }
  
  public static function save($idUser,$sex,$equip)
  {
    // Devo generare un immagine da 0
    // per prima cosa creo una base
    $image = imagecreatetruecolor(702,801);
    // Estraggo tutti i path e i vari livelli
    $toMerge = array();
    $items = self::getItem($sex);
    foreach ((array)$equip as $name => $val)
    {
      $item = $items[$name];
      foreach ((array)$item['img'] as $img)
      {
        $lvl = (int)$img['lvl'];
        if ($toMerge[$lvl] == '') 
          $toMerge[$lvl] = array();
        // Aggiungo questa immagine a questo livello
        $toMerge[$lvl][] = $img['path'];
      }
    }
    // Ordino per livello
    ksort($toMerge);
    
    foreach ((array)$toMerge as $imgs)
    {
      foreach ((array)$imgs as $img)
      {
        if (file_exists('avatar/'.$img.'.png'))
        {
          $toCopy = imagecreatefrompng('avatar/'.$img.'.png');
          imagecopy($image,$toCopy,0,0,0,0,702,801);          
        }
      }
    }
    
    // Una volta finito di compattare il tutto ad alta risoluzione 
    // oscar vuole che lo ridimensiono in modo che non si vedano le sbavature
    $newImg = imagecreatetruecolor(325,391);
    imagecopyresampled($newImg,$image, 0, 0, 0, 0, 325, 391, 702, 801);
    imagejpeg($newImg,'user/'.$idUser.'.jpg',94);
    
    // Ora devo fare i due tagli che mi servono per i messaggi e i report
    
    // Thumb messaggi, coordinate di copia: x:171-640 , y:100-569 
    $newImg = imagecreatetruecolor(50,50);
    imagecopyresampled($newImg,$image, 0, 0, 171, 100, 50, 50, 469, 469 ); 
    imagejpeg($newImg,'user/'.$idUser.'_thumb.jpg',98);
 
    // Thumb report, coordinate di copia: x203-593 , y: 105-275
    $newImg = imagecreatetruecolor(78,34);
    imagecopyresampled($newImg,$image, 0, 0, 203, 105, 78, 34, 390, 170 ); 
    imagejpeg($newImg,'user/'.$idUser.'_rep.jpg',98);
 
    // Aggiorno avatar inserendo i dati che mi ha passato
    // così so da che parte iniziare per future modifiche
    $dati = array();
    $dati['sex'] = $sex; 
    $dati['item'] = $equip;
    $json = json_encode($dati);
    global $db;
    $db->query('UPDATE '.USERS.' SET avatar = "'.addslashes($json).'", avatar_v = avatar_v+1 WHERE id = '.(int)$idUser);
 
    return 'Creazione Avatar Ultimata'; 
  }
  
}


Avatar::init();

Avatar::typeAdd(Avatar::MALE, 'sex');
Avatar::typeAdd(Avatar::MALE, array('capelli','pantaloni'));
Avatar::typeAdd(Avatar::MALE, array('maglia','arma'),true);
Avatar::typeAdd(Avatar::MALE, 'sfondo');

Avatar::typeAdd(Avatar::FEMALE, 'sex');
Avatar::typeAdd(Avatar::FEMALE, array('capelli','pantaloni'));
Avatar::typeAdd(Avatar::FEMALE, array('maglia','arma','orpelli'),true);
Avatar::typeAdd(Avatar::MALE, 'sfondo');

Avatar::itemAdd(Avatar::BOTH,'sfondo',
	array(
		'001_SfondoArancio',
		'001_SfondoBlu',
		'001_SfondoNero',
		'001_SfondoRosso',
		'001_SfondoVerde',
		'001_SfondoViola'
	),'background','sfondo',0);

Avatar::itemAdd(Avatar::BOTH,'sfondo',
	array(
		'001_SfondoFinestra',
		'001_SfondoForesta',
		'001_SfondoPortone',
		'001_SfondoTramonto'
	),'background','sfondo',4);

Avatar::itemAdd(Avatar::BOTH,'editor','200_box','','',0);

Avatar::itemAdd(Avatar::MALE,'male','031_Pg','','',0);
Avatar::itemAdd(Avatar::MALE,'male',
	array(
		'030_Lui_lancia',
		'040_Lui_Bastone',
		'040_Lui_coltello'
	),'mano_dx','arma',0);

Avatar::itemAdd(Avatar::MALE,'male',
	array(
		'032_Lui_pantaloni_integri_azzurri',
		'032_Lui_pantaloni_integri_marroni',
		'032_Lui_pantaloni_integri_neri',
		'032_Lui_pantaloni_integri_verdastri'		
	),'gambe','pantaloni',0);

Avatar::itemAdd(Avatar::MALE,'male',
	array(
		'032_Lui_pantaloni_rotti_marroni',
		'032_Lui_pantaloni_rotti_neri',
		'032_Lui_pantaloni_rotti_rossicci',
		'032_Lui_pantaloni_rotti_verdastri',
		'032_Lui_pantaloni_rotti_violacei',
	),'gambe','pantaloni',2);

Avatar::itemAdd(Avatar::MALE,'male',
	array(
		'033_Lui_Maglia_lunga_beige',
		'033_Lui_Maglia_lunga_celeste',
		'033_Lui_Maglia_lunga_nera',
		'033_Lui_Maglia_lunga_rossa',
		'033_Lui_Maglia_lunga_verde'
	),array('busto','braccio_sx','braccio_dx'),'maglia',0);

Avatar::itemAdd(Avatar::MALE,'male',
	array(
		'033_Lui_Maglia_corta_beige',
		'033_Lui_Maglia_corta_celeste',
		'033_Lui_Maglia_corta_marrone',
		'033_Lui_Maglia_corta_nera',
		'033_Lui_Maglia_corta_rossiccia',
		'033_Lui_Maglia_corta_violacea'
	),'busto','maglia',2);

Avatar::itemAdd(Avatar::MALE,'male',
	array(
		'041_Lui_capelli_corti_neri',
		'041_Lui_capelli_legati_castani',
		'041_Lui_capelli_legati_Grigi',
		'041_Lui_capelli_sciolti_biondi',
		'041_Lui_capelli_sciolti_castani',
		'041_Lui_capelli_sciolti_Neri'
	),'capelli','capelli',2);
		

Avatar::itemAdd(Avatar::FEMALE,'female','031_Pg','','',0);
Avatar::itemAdd(Avatar::FEMALE,'female',
	array(
		'030_Lei_lancia',
		'040_Lei_bastone',
		'040_Lei_coltello'
	),'mano_dx','arma',0);

Avatar::itemAdd(Avatar::FEMALE,'female',
	array(
		'032_Lei_gonna_integra_bianca',
		'032_Lei_gonna_integra_celeste',
		'032_Lei_gonna_integra_marroncina',
		'032_Lei_gonna_integra_nera',
		'032_Lei_gonna_integra_rossiccia',
		'032_Lei_gonna_integra_verdastra',
	),'gambe','pantaloni',0);

Avatar::itemAdd(Avatar::FEMALE,'female',
	array(
		'032_Lei_gonna_rotta_bianca',
		'032_Lei_gonna_rotta_celestina',
		'032_Lei_gonna_rotta_marroncina',
		'032_Lei_gonna_rotta_marrone',
		'032_Lei_gonna_rotta_verdognola',
		'032_Lei_gonna_rotta_violacea'
	),'gambe','pantaloni',2);

Avatar::itemAdd(Avatar::FEMALE,'female',
	array(
		'033_Lei_Maglia_integra_beige',
		'033_Lei_Maglia_integra_celeste',
		'033_Lei_Maglia_integra_lilla',
		'033_Lei_Maglia_integra_nera',
		'033_Lei_Maglia_integra_rossiccia'
	),array('busto','braccio_sx','braccio_dx'),'maglia',0);

Avatar::itemAdd(Avatar::FEMALE,'female',
	array(
		'033_Lei_Maglia_rotta_beige',
		'033_Lei_Maglia_rotta_bluette',
		'033_Lei_Maglia_rotta_celeste',
		'033_Lei_Maglia_rotta_rossiccia',
		'033_Lei_Maglia_rotta_verde',
	),'busto','maglia',2);

Avatar::itemAdd(Avatar::FEMALE,'female',
	array(
		'041_Lei_Capelli_corti_biondi',
		'041_Lei_Capelli_corti_castani',
		'041_Lei_Capelli_cortissimi_mogano',
		'041_Lei_Capelli_cortissimi_neri',
		'041_Lei_Capelli_lunghi_biondi',
		'041_Lei_Capelli_lunghi_neri',
		'041_Lei_Capelli_lunghi_rossi',
		'041_Lei_Capelli_mossi_castani',
		'041_Lei_Capelli_mossi_scuri',
	),'capelli','capelli',2);
		
Avatar::itemAdd(Avatar::FEMALE,'female',
	array(
		'050_Lei_orecchini',
		'050_Lei_orecchini_rubino',
	),array('orecchio_sx','orecchio_dx'),'orpelli',5);
?>