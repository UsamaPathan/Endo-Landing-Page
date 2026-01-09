<footer id="footer">
    <div class="footer-upper">
        <div class="footer-holder">
            <div class="footer-column">
                <h3>Lehi Office</h3>
                <div class="address-holder">
                    <ul class="address-list">
                        <li><div class="icon-holder"><img src="images/icon-mail.png" alt="Email"></div><a href="mailto:&#110;&#117;&#114;&#115;&#101;&#115;&#064;&#101;&#110;&#100;&#111;&#099;&#114;&#105;&#110;&#111;&#108;&#111;&#103;&#105;&#115;&#116;&#116;&#104;&#121;&#114;&#111;&#105;&#100;&#046;&#099;&#111;&#109;">&#110;&#117;&#114;&#115;&#101;&#115;&#064;&#101;&#110;&#100;&#111;&#099;&#114;&#105;&#110;&#111;&#108;&#111;&#103;&#105;&#115;&#116;&#116;&#104;&#121;&#114;&#111;&#105;&#100;&#046;&#099;&#111;&#109;</a></li>
                        <li><div class="icon-holder"><img src="images/icon-tel.png" alt="Phone"></div><a href="tel:8018718366">(801) 871-8366</a> </li>
                        <li><div class="icon-holder"><img src="images/icon-fax.png" alt="Fax"></div>801-375-3810</li>
                        <li><div class="icon-holder"><img src="images/icon-pin.png" alt="Address"></div>3000 N Triumph Blvd #340 Lehi, UT 84043 (inside Mountain Point Medical Center).</li>
                        <li><div class="icon-holder"><img src="images/icon-map.png" alt="map"></div><a style="text-decoration: underline;" rel="dofollow" target="_blank" href="https://goo.gl/maps/AhG4wRyNYZxBraJT6">Map + Directions</a></li>
                    </ul>
                </div>
                <p><strong>Availability: Tuesday &#38; Wednesday</strong></p>
            </div>
            <div class="footer-column">
                <h3>SALT LAKE CITY OFFICE</h3>
                <div class="address-holder">
                    <ul class="address-list">
                        <li><div class="icon-holder"><img src="images/icon-mail.png" alt="Email"></div><a href="mailto:&#110;&#117;&#114;&#115;&#101;&#115;&#064;&#101;&#110;&#100;&#111;&#099;&#114;&#105;&#110;&#111;&#108;&#111;&#103;&#105;&#115;&#116;&#116;&#104;&#121;&#114;&#111;&#105;&#100;&#046;&#099;&#111;&#109;">&#110;&#117;&#114;&#115;&#101;&#115;&#064;&#101;&#110;&#100;&#111;&#099;&#114;&#105;&#110;&#111;&#108;&#111;&#103;&#105;&#115;&#116;&#116;&#104;&#121;&#114;&#111;&#105;&#100;&#046;&#099;&#111;&#109;</a></li>
                        <li><div class="icon-holder"><img src="images/icon-tel.png" alt="Phone"></div><a href="tel:8018718366">(801) 871-8366</a> </li>
                        <li><div class="icon-holder"><img src="images/icon-fax.png" alt="Fax"></div>801-375-3810</li>
                        <li><div class="icon-holder"><img src="images/icon-pin.png" alt="Address"></div>Suite 200, 4465 South 900 East, Salt Lake City, UT 84124</li>
                        <li><div class="icon-holder"><img src="images/icon-map.png" alt="map"></div><a style="text-decoration: underline;" target="_blank" href="https://goo.gl/maps/W6RWHMsShGZBDvVz8">Map + Directions</a></li>
                    </ul>
                </div>
                <p><strong>Availability: Mon - Tue - Thur - Fri</strong></p>
            </div>
            <div class="footer-column social-media">
                <h3>Follow Us On Social</h3>
                <div class="address-holder">
                    <ul class="address-list">
                        <li><a href="https://web.facebook.com/EndocrinologyCenterUtah/" target="_blank">Facebook</a></li>
                        <li><a href="https://twitter.com/endocrinologyUT" target="_blank">Twitter</a></li>
                        <li><a href="https://www.instagram.com/EndocrinologyCenterUtah/" target="_blank">Instagram</a></li>
                        <li><a href="https://www.linkedin.com/company/endocrinologist-thyroid" target="_blank">Linkedin</a></li>
                        <li><a href="https://www.youtube.com/channel/UCsXHRPuS2gi9YqSJQ7EsPiw" target="_blank">YouTube</a></li>
                        <!--<li><a href="#">Google</a></li>-->
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom" style="justify-content: space-between; display: flex; flex-wrap: wrap; width: 100%; ">
        <div class="copyright"><p>Copyright © 2024 . All rights reserved.</p></div>
        <div class="powered-by"><p>Designed and Developed by</p><a href="http://uintadigital.com/"><img src="images/uintalogo.png" alt="Uinta Digital"></a></div>
    </div>
</footer>


<script>
    $(function(){
		$('#nav a').filter(function(){return this.href==location.href}).parent().addClass('active').siblings().removeClass('active')
		$('#nav a').click(function(){
			$(this).parent().addClass('active').siblings().removeClass('active')	
		})
	})
    
    
    $(window).scroll(function() {    
        var scroll = $(window).scrollTop();

        if (scroll >= 50) {
            $("body").addClass("darkHeader");
        } else {
            $("body").removeClass("darkHeader");
        }
    });
    
    $(".nav-opener").click(function(e) {
      e.stopPropagation();
      $("body").toggleClass('nav-active');
    });
    
    $("#nav li.dropdown").click(function(e) {
      e.stopPropagation();
      $("body").toggleClass('drop-active');
    });
</script>
<script>
        $(function(){
            $('#datetime1').datetimepicker();
        });
        /*
        $('#date1').datepicker({
            changeMonth: true,
            changeYear: true,
            showButtonPanel: true,
            dateFormat: "m/d/yy"
        });
        */
</script>
<script>
    function frmSubmit(el){
        //console.log(el);
        //console.log($(el).serialize());
		if(bl==true && resp!=""){
		grecaptcha.reset();
			$('#recaptcha_p').hide(1000);
			
        $(el).find('button').prop('disabled',true);
        $.post('process_form.php',$(el).serialize(),function(data){
            $(el).find('input').prop('disabled',true);
            $(el).find('button').prop('disabled',true);
            $(el).find('textarea').prop('disabled',true);
            //$('#apptmt_frm input, #apptmt_frm button').prop('disabled',true);
            $(el).trigger('reset');
            $(el).find('.success-msg').show();
        });
        return false;
		
		}
		else
		{
			$('#recaptcha_p').show(1000);
			return false;
		}
    }
</script>
<script>
    $(document).ready(function(){
      // Add smooth scrolling to all links
      $("#nav a, .banner-holder .btn-default").on('click', function(event) {

        // Make sure this.hash has a value before overriding default behavior
        if (this.hash !== "") {
          // Prevent default anchor click behavior
          event.preventDefault();

          // Store hash
          var hash = this.hash;

          // Using jQuery's animate() method to add smooth page scroll
          // The optional number (800) specifies the number of milliseconds it takes to scroll to the specified area
          $('html, body').animate({
            scrollTop: $(hash).offset().top
          }, 800, function(){

            // Add hash (#) to URL when done scrolling (default click behavior)
            window.location.hash = hash;
          });
        } // End if
      });
    });
</script>
<link rel="stylesheet" type="text/css" href="css/jquery.datetimepicker.min.css">
<script src="js/jquery.datetimepicker.full.min.js"></script>