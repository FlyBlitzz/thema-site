<?php 
/**
* Accordian FrontPage Core - Joomla Module
* Version			: 3.0
* Created by		: RBO Team::RumahBelanja.com - AppsNity Project::AppsNity.Com
* Created on		: December 2008 (Joomla 1.5.x) - December 2010 (Joomla 1.6.x) - December 2011 (Joomla 1.7.x)
* Updated on		: Oct 1st, 2014 (Only for Joomla 3.x.x)
* Package			: Joomla 3.x.x
* License			: http://www.gnu.org/copyleft/gpl.html GNU/GPL, see LICENSE.php
*/

// no direct access
defined('_JEXEC') or die('Restricted access'); 

//JHTML::_('behavior.framework');
?>
<div class="accordion afc <?php echo $num_afc; ?>" id="accordionfp_<?php echo $nummod_afc; ?>">
	
<?php foreach ($list as $item) :  ?>
	<div class="accordion-group">
		<div class="accordion-heading">
		<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionfp_<?php echo $nummod_afc; ?>" 
			href="<?php if ($collapse_config=="alias"):?>#<?php echo $collapse_tag;?>_<?php echo $hit_count;?><?php endif;?><?php if ($collapse_config=="titlelink"):?>#<?php echo $item->alias;?><?php endif;?>">
				<?php echo $item->title; ?>
		</a>
		</div>
		<div id="<?php if ($collapse_config=="alias"):?><?php echo $collapse_tag;?>_<?php echo $hit_count;?><?php endif;?><?php if ($collapse_config=="titlelink"):?><?php echo $item->alias;?><?php endif;?>" 
		class="accordion-body collapse <?php if(($count==$hit_count) && ($in_collapse==1)):?>in<?php endif; ?>">
			<div class="accordion-inner">
			<?php if (($params->get('show_author')) || ($params->get('show_date'))) {?>
			<div class="dateauthor">
				<?php if ($params->get('show_date')) {?>
					<?php echo $item->created; ?>
				<?php } ?>
				<?php if ($params->get('show_author')) {?>
					<?php echo $separator_author; ?> <?php echo $item->name; ?>
				<?php } ?>
			</div>
			<?php } ?>
			
			<div class="content">
				<?php if (!$params->get('intro_only')) :
					echo $item->afterDisplayTitle;
				endif; ?>

				<?php echo $item->beforeDisplayContent; ?>

				<?php echo $item->introtext;?>

				<?php if (isset($item->link) && $item->readmore != 0 && $params->get('readmore')) :
					echo '<a class="readmore" href="'.$item->link.'">'.$item->linkText.'</a>';
				endif; ?>
			</div>
			
			</div>
		</div>
	</div>
		<?php $hit_count=$hit_count-1; ?>
<?php endforeach; ?>
	
</div>