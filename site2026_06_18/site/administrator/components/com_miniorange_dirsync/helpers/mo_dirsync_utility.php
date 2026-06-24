<?php
/**     You should have received a copy of the GNU General Public License
    along with this program.  If not, see <http://www.gnu.org/licenses/>
* @package 		miniOrange LDAP
* @license		http://www.gnu.org/copyleft/gpl.html GNU/GPL, see LICENSE.php
*/
/**
This class contains all the utility functions

**/
defined( '_JEXEC' ) or die( 'Restricted access' );
use Joomla\CMS\Document\HtmlDocument;
use Joomla\CMS\Factory;
$document = Factory::getApplication()->getDocument();
class MoDirsyncUtility{
	
public static function mo_ldap_feedback_form($tpostData){
?>
	<!-- <script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script> -->
	<div class="mo_ldap_container" style="font-family: 'Poppins', Arial, sans-serif">
 	    <h1 style="margin-left:35%">Feedback Form for LDAP</h1>
		<div class="mo_ldap_row mo_ldap_justify-content-center">
			<div class="mo_ldap_col-lg-10">
				<div class="mo_ldap_wrapper">
					<div class="mo_ldap_row mo_ldap_no-gutters">
					<div class="mo_ldap_col-md-6 mo_ldap_d-flex mo_ldap_align-items-stretch">
						<div class="mo_ldap_contact-wrap mo_ldap_w-100 mo_ldap_p-md-5 mo_ldap_p-4 mo_ldap_py-5">
						  <h3 style="margin-left: 5%; color:white;">What Happened</h3>
							<form method="POST" id="contactForm" name="contactForm" class="contactForm">
			  					<input type="hidden" name="ldap_feedback" value="ldap_feedback"/>
								<div class="mo_ldap_row">
								<div class="mo_ldap_col-md-12">
									<div class="mo_ldap_form-group">
								<br>
							  <?php $deactivate_reasons=array(
								"Configuration Issues",
								"Require Assistance",
								"Pricing Concerns",
								"Does not fit our requirements",
								"Other Reasons"
								);
								foreach ($deactivate_reasons as $deactivate_reasons) { ?>
								 <div class="radio" style="padding:1px;margin-left:2%">
									<label style="font-weight:normal;font-size:14.6px; color:white;" for="<?php echo $deactivate_reasons; ?>">
									<input type="radio" name="deactivate_plugin" value="<?php echo $deactivate_reasons; ?>" required>
									 <?php echo $deactivate_reasons; ?></label>
								  </div>
							  <?php } ?>
								</div>
							</div>
	
							<div class="mo_ldap_col-md-12">
								<div class="mo_ldap_form-group" style="margin-left: 5%; margin-right:10%">
							       <textarea id="query_feedback" name="query_feedback" class="mo_ldap_form-control" style="background-color:white;border-radius:10px;padding-left:20px;" cols="30" rows="6" placeholder="Write your query here"></textarea>
								</div>
							</div>
	
							<div class="mo_ldap_col-md-12"> 
								<div class="mo_ldap_form-group"  style="margin-left: 5%; margin-right:10%;">
	         					  <input type="email" name="feedback_email" class="mo_ldap_form-control"style="background-color:white;border-radius:10px;padding-left:20px;" required placeholder="Enter your email id here" />
			      				</div>
							</div>
											
						  <?php foreach ($tpostData['cid'] as $key) { ?>
						  <input type="hidden" name="result[]" value=<?php echo $key ?>>
						  <?php } ?>
						  <br><br>
						  <div class="mojsp_modal-footer" style="margin-left:45%; text-align: center;">
							<input style="cursor: pointer;font-size: large;" type="submit" name="miniorange_feedback_submit" class="mo_ldap_btn mo_ldap_btn-primary mo_ldap_button-primary" value="Submit"/>
						  </div>
						
					
						</div>
					</form>
					</div>
					</div>
					<!-- do not delete-->
				  <!-- <form name="f" method="post" action="" id="mojsp_feedback_form_close">
						<input type="hidden" name="option" value="mojsp_skip_feedback"/>
					</form> -->
											
				  
								<div class="mo_ldap_col-md-6 mo_ldap_d-flex mo_ldap_align-items-stretch">
									<div class="mo_ldap_info-wrap mo_ldap_w-100">
										<h3 style="margin-left: 5%; color:black;">Contact Information</h3>
										<p style="margin-left: 5%">If you have any questions or queries related to the plugin, you can reach out to us in the details below</p>
								<div class="mo_ldap_dbox mo_ldap_w-100 mo_ldap_d-flex mo_ldap_align-items-center">
									<div class="mo_ldap_icon mo_ldap_d-flex mo_ldap_align-items-center mo_ldap_justify-content-center">
										<span class="fa fa-phone"></span>
									</div>
									<div class="mo_ldap_text pl-3">
									<p><span class="fa-solid fa-phone" style="color:black">Phone:</span> <a href="tel://9786589387" style="color:black">+1 978 658 9387</a></p>
								  </div>
							  </div>
								<div class="mo_ldap_dbox mo_ldap_w-100 mo_ldap_d-flex mo_ldap_align-items-center">
									<div class="mo_ldap_icon mo_ldap_d-flex mo_ldap_align-items-center mo_ldap_justify-content-center">
										<span class="fa fa-paper-plane"></span>
									</div>
									<div class="mo_ldap_text pl-3">
									<p><span class="fa-solid fa-envelope" style="color:black">Email:</span> <a href="mailto:info@yoursite.com" style="color:black">joomlasupport@xecurify.com</a></p>
								  </div>
							  </div>
								<div class="mo_ldap_dbox mo_ldap_w-100 mo_ldap_d-flex mo_ldap_align-items-center">
									<div class="mo_ldap_icon mo_ldap_d-flex mo_ldap_align-items-center mo_ldap_justify-content-center">
										<span class="fa fa-globe"></span>
									</div>
									<div class="mo_ldap_text pl-3">
									<p><span class="fas fa-globe" style="color:black">Website:</span> <a href="#" style="color:black">miniorange.com</a></p>
								  </div>
							  </div>
						  </div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
	
	  <script src="http://code.jquery.com/jquery-1.11.3.min.js"></script>
	  <script>
		jQuery('input:radio[name="deactivate_plugin"]').click(function () {
		  var reason=jQuery(this).val();
		  jQuery('#query_feedback').removeAttr('required')
			if (reason=='Configuration Issues') {
			  jQuery('#query_feedback').attr("placeholder", "Can you please describe the issue in detail?");
			} else if (reason=="Require Assistance") {
			  jQuery('#query_feedback').attr("placeholder", "Feel free to let us know where we can assist your better");
			}else if (reason=="Pricing Concerns") {
			  jQuery('#query_feedback').attr("placeholder", "Let us know what you feel about the pricing of the plugins"); 
				   }else if (reason=="Does not fit our requirements") {
			  jQuery('#query_feedback').attr("placeholder", "Let us know the features that you are looking for"); 
					}
			else if (reason=="Other Reasons:") {
			  jQuery('#query_feedback').attr("placeholder", "Can you let us know the reason for deactivation");
			  jQuery('#query_feedback').prop('required', true);
			} else if (reason=="Not able to Configure") {
			   jQuery('#query_feedback').attr("placeholder", "Not able to Configure? let us know so that we can improve the interface");
			}
		});
	
	  </script>
	  
<style>
  .mo_ldap_container {
	width: 100%;
	padding-right: 15px;
	padding-left: 15px;
	margin-right: auto;
	margin-left: auto; }
	@media (min-width: 576px) {
	  .mo_ldap_container {
	  max-width: 540px; } }
	@media (min-width: 768px) {
	  .mo_ldap_container {
	  max-width: 720px; } }
	@media (min-width: 992px) {
	  .mo_ldap_container {
	  max-width: 960px; } }
	@media (min-width: 1200px) {
	  .mo_ldap_container {
	   max-width: 1140px; } }
	  .mo_ldap_row {
	  display: -webkit-box;
	  display: -ms-flexbox;
	  display: flex;
	  -ms-flex-wrap: wrap;
	  flex-wrap: wrap;
	  margin-right: -15px;
	  margin-left: -15px; }
	
	.mo_ldap_no-gutters {
	  margin-right: 0;
	  margin-left: 0; }
	  .mo_ldap_no-gutters > .col,
	  .mo_ldap_no-gutters > [class*="col-"] {
	  padding-right: 0;
	  padding-left: 0; }
	
	
	.mo_ldap_col-auto, ..mo_ldap_col-md-1, .mo_ldap_col-md-2, .mo_ldap_col-md-3, .mo_ldap_col-md-4, .mo_ldap_col-md-5, .mo_ldap_col-md-6, .mo_ldap_col-md-7, .mo_ldap_col-md-8, .mo_ldap_col-md-9, .mo_ldap_col-md-10, .mo_ldap_col-md-11, .mo_ldap_col-md-12, .mo_ldap_col-md,
	.mo_ldap_col-md-auto, ..mo_ldap_col-lg-6, .mo_ldap_col-lg-12, .mo_ldap_col-lg,
	.mo_ldap_col-lg-auto {
	  position: relative;
	  width: 100%;
	  padding-right: 15px;
	  padding-left: 15px; }
	
	.mo_ldap_col {
	  -ms-flex-preferred-size: 0;
	  flex-basis: 0;
	  -webkit-box-flex: 1;
	  -ms-flex-positive: 1;
	  flex-grow: 1;
	  max-width: 100%; }
	
	.mo_ldap_col-auto {
	  -webkit-box-flex: 0;
	  -ms-flex: 0 0 auto;
	  flex: 0 0 auto;
	  width: auto;
	  max-width: 100%; }
	
	@media (min-width: 768px) {
	  
	
	  .mo_ldap_col-md-6 {
		-webkit-box-flex: 0;
		-ms-flex: 0 0 50%;
		flex: 0 0 50%;
		max-width: 50%; }
	
	  .mo_ldap_col-md-12 {
		-webkit-box-flex: 0;
		-ms-flex: 0 0 100%;
		flex: 0 0 100%;
		max-width: 100%; }
	 }
	
	@media (min-width: 992px) {
	  .mo_ldap_col-lg {
		-ms-flex-preferred-size: 0;
		flex-basis: 0;
		-webkit-box-flex: 1;
		-ms-flex-positive: 1;
		flex-grow: 1;
		max-width: 100%; }
	  .mo_ldap_col-lg-auto {
		-webkit-box-flex: 0;
		-ms-flex: 0 0 auto;
		flex: 0 0 auto;
		width: auto;
		max-width: 100%; }
	
	
	  .mo_ldap_col-lg-6 {
		-webkit-box-flex: 0;
		-ms-flex: 0 0 50%;
		flex: 0 0 50%;
		max-width: 50%; }
	
	  .mo_ldap_col-lg-12 {
		-webkit-box-flex: 0;
		-ms-flex: 0 0 100%;
		flex: 0 0 100%;
		max-width: 100%; }
	
	   }
	
	
	
	.mo_ldap_form-control {
	  display: block;
	  width: 100%;
	  height: calc(1.5em + 0.75rem + 2px);
	  padding: 0.375rem 0.75rem;
	  font-size: 1rem;
	  font-weight: 400;
	  line-height: 1.5;
	  color: black;
	  background-color: white;
	  background-clip: padding-box;
	  border: 1px solid #ced4da;
	  border-radius: 0.25rem;
	  -webkit-transition: border-color 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
	  transition: border-color 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
	  -o-transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
	  transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
	  transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out; }
	  @media (prefers-reduced-motion: reduce) {
		.mo_ldap_form-control {
		  -webkit-transition: none;
		  -o-transition: none;
		  transition: none; } }
	  .mo_ldap_form-control::-ms-expand {
		background-color: transparent;
		border: 0; }
	  .mo_ldap_form-control:focus {
		color: black !important;
		background-color: #fff;
		border-color: #80bdff;
		outline: 0;
		-webkit-box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
		box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25); }
	  .mo_ldap_form-control::-webkit-input-placeholder {
		color: black;
		opacity: 1; }
	  .mo_ldap_form-control:-ms-input-placeholder {
		color: black;
		opacity: 1; }
	  .mo_ldap_form-control::-ms-input-placeholder {
		color: black;
		opacity: 1; }
	  .mo_ldap_form-control::placeholder {
		color: black;
		opacity: 1; }
	  .mo_ldap_form-control:disabled, .mo_ldap_form-control[readonly] {
		background-color: #e9ecef;
		opacity: 1; }
	
	
	.mo_ldap_form-control-lg {
	  height: calc(1.5em + 1rem + 2px);
	  padding: 0.5rem 1rem;
	  font-size: 1.25rem;
	  line-height: 1.5;
	  border-radius: 0.3rem; }
	
	
	.mo_ldap_form-group {
	  margin-bottom: 1rem; 
	  padding-left:20px;
	}
	
	.mo_ldap_form-text {
	  display: block;
	  margin-top: 0.25rem; }
	
	.mo_ldap_btn {
	  display: inline-block;
	  font-weight: 400;
	  color: #212529;
	  text-align: center;
	  vertical-align: middle;
	  -webkit-user-select: none;
	  -moz-user-select: none;
	  -ms-user-select: none;
	  user-select: none;
	  background-color: transparent;
	  border: 1px solid transparent;
	  padding: 0.375rem 0.75rem;
	  font-size: 1rem;
	  line-height: 1.5;
	  border-radius: 0.25rem;
	  -webkit-transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
	  transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
	  -o-transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
	  transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
	  transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out; }
	  @media (prefers-reduced-motion: reduce) {
		.mo_ldap_btn {
		  -webkit-transition: none;
		  -o-transition: none;
		  transition: none; } }
	  .mo_ldap_btn:hover {
		color: #212529;
		text-decoration: none; }
	  .mo_ldap_btn:focus, .mo_ldap_btn.focus {
		outline: 0;
		-webkit-box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
		box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25); }
	  .mo_ldap_btn.disabled, .mo_ldap_btn:disabled {
		opacity: 0.65; }
	
	.mo_ldap_btn-primary {
	  color: #fff;
	  background-color: #007bff;
	  border-color: #007bff; }
	  .mo_ldap_btn-primary:hover {
		color: #fff;
		background-color: #0069d9;
		border-color: #0062cc; }
	  .mo_ldap_btn-primary:focus, .mo_ldap_btn-primary.focus {
		-webkit-box-shadow: 0 0 0 0.2rem rgba(38, 143, 255, 0.5);
		box-shadow: 0 0 0 0.2rem rgba(38, 143, 255, 0.5); }
	  .mo_ldap_btn-primary.disabled, .mo_ldap_btn-primary:disabled {
		color: #fff;
		background-color: #007bff;
		border-color: #007bff; }
	

	.mo_ldap_d-flex {
	  display: -webkit-box !important;
	  display: -ms-flexbox !important;
	  display: flex !important; }
	
	.mo_ldap_justify-content-center {
	  -webkit-box-pack: center !important;
	  -ms-flex-pack: center !important;
	  justify-content: center !important; }
	
	.mo_ldap_align-items-center {
	  -webkit-box-align: center !important;
	  -ms-flex-align: center !important;
	  align-items: center !important; }
	
	.mo_ldap_align-items-stretch {
	  -webkit-box-align: stretch !important;
	  -ms-flex-align: stretch !important;
	  align-items: stretch !important; }
	
	.mo_ldap_w-100 {
	  width: 100% !important; }
	
	body {
	  font-family: "Poppins", Arial, sans-serif;
	  font-size: 16px;
	  line-height: 1.8;
	  font-weight: normal;
	  background: #fafafa;
	  color: #666666; }
	
	
	.mo_ldap_bg-primary {
	  background: black !important; }
	
	.mo_ldap_form-control {
	  height: 52px;
	  background: transparent;
	  font-size: 14px;
	  border-radius: 0px;
	  -webkit-box-shadow: none !important;
	  box-shadow: none !important;
	  border: 1px solid rgba(255, 255, 255, 0.2); }
	
	
	textarea.mo_ldap_form-control {
	  height: inherit !important; }
	
	.mo_ldap_wrapper {
	  width: 100%;
	  overflow: hidden;
	  border-radius: 10px;
	  -webkit-box-shadow: 0px 21px 41px -13px rgba(0, 0, 0, 0.18);
	  -moz-box-shadow: 0px 21px 41px -13px rgba(0, 0, 0, 0.18);
	  box-shadow: 0px 21px 41px -13px rgba(0, 0, 0, 0.18); }
	
	.mo_ldap_contact-wrap {
	  background: #a57777; }
	  .contact-wrap h3 {
		color: #fff; }
	
	.mo_ldap_info-wrap {
	  background-image: linear-gradient(to right, #fae5e2, #f0eed6, #f5e9dd);}
	  .mo_ldap_info-wrap h3 {
		color: white;
		font-size: 18px;
		position: relative; }
	  .mo_ldap_info-wrap .mo_ldap_dbox {
		width: 100%;
		margin-bottom: 25px; }
		.mo_ldap_info-wrap .mo_ldap_dbox:last-child {
		  margin-bottom: 0; }
		.info-wrap .mo_ldap_dbox p {
		  margin-bottom: 0; }
		  .mo_ldap_info-wrap .mo_ldap_dbox p span {
			font-weight: 400;
			color: #fff; }
		  .mo_ldap_info-wrap .mo_ldap_dbox p a {
			color: rgba(255, 255, 255, 0.3); }
		.mo_ldap_info-wrap .mo_ldap_dbox .mo_ldap_icon {
		  width: 50px;
		  height: 50px;
		  border-radius: 50%;
		  background: rgba(255, 255, 255, 0.02); }
		  .mo_ldap_info-wrap .mo_ldap_dbox .mo_ldap_icon span {
			font-size: 20px;
			color: #fff; }
		.mo_ldap_info-wrap .mo_ldap_dbox .mo_ldap_text {
		  width: calc(100% - 50px); }
	
	.mo_ldap_btn {
	  padding: 12px 16px;
	  cursor: pointer;
	  border-width: 1px;
	  border-radius: 2px;
	  font-size: 14px;
	  font-weight: 400;
	  -webkit-box-shadow: 0px 10px 20px -6px rgba(0, 0, 0, 0.12);
	  -moz-box-shadow: 0px 10px 20px -6px rgba(0, 0, 0, 0.12);
	  box-shadow: 0px 10px 20px -6px rgba(0, 0, 0, 0.12);
	  position: relative;
	  -webkit-transition: 0.3s;
	  -o-transition: 0.3s;
	  transition: 0.3s; }
	  @media (prefers-reduced-motion: reduce) {
		.mo_ldap_btn {
		  -webkit-transition: none;
		  -o-transition: none;
		  transition: none; } }
	  .mo_ldap_btn:hover, .mo_ldap_btn:active, .mo_ldap_btn:focus {
		outline: none !important;
		-webkit-box-shadow: 0px 10px 20px -6px rgba(0, 0, 0, 0.22) !important;
		-moz-box-shadow: 0px 10px 20px -6px rgba(0, 0, 0, 0.22) !important;
		box-shadow: 0px 10px 20px -6px rgba(0, 0, 0, 0.22) !important; }
	  .mo_ldap_btn.mo_ldap_btn-primary {
		background: black !important;
		border-color: black !important;
		color: #fff; }
		.mo_ldap_btn.btn-primary:hover, .mo_ldap_btn.mo_ldap_btn-primary:focus {
		  border-color: #d67a0c !important;
		  background: #d67a0c !important; }
	
	.mo_ldap_contactForm .mo_ldap_form-control {
	  border: none;
	  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
	  padding: 0; }
	
	#mo_ldap_contactForm {
	  color: #f65c78;
	  font-size: 12px; }
	   </style>
	
<?php }	
}
?>