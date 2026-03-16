<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>Event Management System</title>
        <?php require 'utils/styles.php'; ?>
        <?php require 'utils/scripts.php'; ?>
    </head>
    <body>
        <?php require 'utils/header.php'; ?>
        <div class="content">
            <div class="container">
                <div class="col-md-12">
                    <h1>Our Venues</h1>
                </div>
            </div>
			
            <div class="container">
            <div class="col-md-12">
            <hr>
            </div>
            </div>
			
            <div class="row">
                <section>
                    <div class="container">
                        <div class="col-md-4">
                            <img src="images/up.jpg" class="img-responsive">
                        </div>
                        <div class="modal fade" id="urbanxchange" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h4 class="modal-title" id="myModalLabel">Up Diliman</h4>
                                    </div>
                                    <div class="row">
                                        <div class="modal-body">
                                            <div class="col-md-6">
                                                <img src="images/up.jpg" class="img-responsive">
                                            </div>
                                            <div class="modaltext1 col-md-6">
                                                <h5>Up Diliman</h5>
                                                <p>With modern facilities, audio-visual equipment for presentations, and spacious halls
                                                   suitable for formal programs, the event venues in UP Diliman provide an excellent environment 
                                                   for academic and social gatherings.</p>
                                            </div> 
                                            <div class="modaltext2 col-md-12">
                                                <p>
                                                The campus also features nearby lounges, open gardens, and reception areas 
                                                that can be used for networking sessions or pre- and post-event activities.</p>

                                                <p>Accommodating around 80 guests for seminars or conferences and up to 200 guests for 
                                                   cultural programs or cocktail-style events, these versatile university spaces offer both 
                                                   comfort and professionalism. The surrounding campus atmosphere adds character and inspiration,
                                                   making it a perfect location for academic events, foundation day celebrations, workshops, and cultural festivals.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                    <button type="button" class="btn btn-default closebtn" data-dismiss="modal">Close</button><p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="subcontent col-md-8">
                            <h1 class="title">Up Diliman</h1>
                            <p class="location">Osmeña Avenue, UP Diliman</p>
                            <p class="definition">With modern facilities, audio-visual equipment for presentations, and spacious halls suitable for formal programs,
                                                  the event venues in UP Diliman provide an excellent environment for academic and social gatherings. The campus also 
                                                  features nearby lounges, open gardens, and reception areas that can be used for networking sessions or pre- and post-event activities.</p>
                            <hr class="customline3">
                            <button type="button" class="btn btn-default btn-md" data-toggle="modal" data-target="#urbanxchange">
                            More Details  <span class="glyphicon glyphicon-new-window" aria-hidden="true"></span>
                            </button>
                        </div>
                    </div>
                </section>
            </div>
			
            <div class="container">
            <div class="col-md-12">
            <hr>
            </div>
            </div>

            <div class="row">
                <section>
                    <div class="container">
                        <div class="col-md-4">
                            <img src="images/north.png" class="img-responsive">
                        </div>
                        <div class="modal fade" id="ananasbar" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="row">
                                        <div class="modal-body">
                                            <div class="col-md-6">
                                                <img src="images/north.png" class="img-responsive">
                                            </div>
                                            <div class="modaltext1 col-md-6">
                                                <h5>SM North</h5>
                                                <p>Located inside SM North EDSA, the Skydome is a versatile indoor event space ideal for concerts,
                                                   corporate gatherings, cultural festivals, and school celebrations.
                                                </p>
                                            </div> 
                                            <div class="modaltext2 col-md-12">
                                                <p>Its high ceilings, professional lighting, and wide floor area allow organizers to host 
                                                   vents for hundreds to thousands of guests with ease.</p>

                                                <p>With full audio-visual capabilities, staging options, and nearby amenities, 
                                                   the Skydome can accommodate seminars, foundation day celebrations, exhibitions,
                                                   and large-scale performances. The surrounding mall areas provide convenient access 
                                                   for guests, pre-event receptions, and post-event activities.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                    <button type="button" class="btn btn-default closebtn" data-dismiss="modal">Close</button><p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="subcontent col-md-8">
                            <h1 class="title">SM North</h1>
                            <p class="location">North Avenue cor. EDSA, Brgy. Bago Bantay</p>
                            <p class="definition">Located inside SM North EDSA, the Skydome is a versatile indoor event space ideal for concerts,
                                                  corporate gatherings, cultural festivals, and school celebrations. Its high ceilings, professional lighting, 
                                                  and wide floor area allow organizers to host events for hundreds to thousands of guests with ease.</p>
                            <hr class="customline3">
                            <button type="button" class="btn btn-default btn-md" data-toggle="modal" data-target="#ananasbar">
                            More Details  <span class="glyphicon glyphicon-new-window" aria-hidden="true"></span>
                            </button>
                        </div>
                    </div>
                </section>
            </div>
			
            <div class="container">
            <div class="col-md-12">
                <hr>
            </div>
            </div>

            <div class="row">
                <section>
                    <div class="container">
                        <div class="col-md-4">
                            <img src="images/complex.jpg" class="img-responsive">
                        </div>    
                        <div class="modal fade" id="argyle" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h4 class="modal-title" id="myModalLabel">Amoranto Sports Complex</h4>
                                    </div>
                                    <div class="row">
                                        <div class="modal-body">
                                            <div class="col-md-6">
                                                <img src="images/complex.jpg" class = "img-responsive">
                                            </div>
                                            <div class="modaltext1 col-md-6">
                                                <h5>Amoranto Sports Complex</h5>
                                                <p>The Amoranto Sports Complex is a premier facility for sporting events, athletic tournaments, and school competitions</p>
                                            </div> 
                                            <div class="modaltext2 col-md-12">
                                                <p>Featuring basketball courts, football fields, and open training areas, it provides an ideal setting for sports 
                                                   festivals, foundation day games, and physical education programs.</p>

                                                <p>With seating arrangements for spectators and well-maintained courts and fields, the venue can accommodate hundreds of 
                                                   athletes and viewers. The complex also includes locker rooms, training areas, and open spaces suitable for warm-ups, 
                                                   team gatherings, or outdoor activities.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                    <button type="button" class="btn btn-default closebtn" data-dismiss="modal">Close</button><p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="subcontent col-md-8">
                            <h1 class="title">Amoranto Sports Complex</h1>
                            <p class="location">Quezon Avenue, Brgy. PaligsahanQuezon City 1103</p>
                            <p class="definition">The Amoranto Sports Complex is a premier facility for sporting events, athletic tournaments, and school competitions. 
                                                  Featuring basketball courts, football fields, and open training areas, it provides an ideal setting for sports 
                                                  festivals, foundation day games, and physical education programs.</p>
                            <hr class="customline3">   
                            <button type="button" class="btn btn-default btn-md" data-toggle = "modal" data-target = "#argyle">
                            More Details  <span class="glyphicon glyphicon-new-window" aria-hidden="true"></span> 
                            </button>
                        </div>
                    </div>
                </section>
            </div>
			
            <div class="container">
            <div class="col-md-12">
                <hr>
            </div>
            </div>

            <div class="row">
                <section>
                    <div class="container">
                        <div class="col-md-4">
                            <img src="images/acuzar.png" class = "img-responsive">
                        </div>
                        <div class="modal fade" id="munich" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h4 class="modal-title" id="myModalLabel">Las Casas Filipinas de Acuzar</h4>
                                    </div>
                                    <div class="row">
                                        <div class="modal-body">
                                            <div class="col-md-6">
                                                <img src="images/acuzar.png" class = "img-responsive">
                                            </div>
                                            <div class="modaltext1 col-md-6">
                                                <h5>TLas Casas Filipinas de Acuzar</h5>
                                                <p>Set in Bagac, Bataan, Las Casas Filipinas de Acuzar is a beautifully restored heritage resort featuring
                                                   Spanish-era houses and architecture.</p>
                                            </div> 
                                            <div class="modaltext2 col-md-12">
                                                <p>Set in Bagac, Bataan, Las Casas Filipinas de Acuzar is a beautifully restored heritage resort featuring
                                                   Spanish-era houses and architecture. This venue provides a unique and aesthetic backdrop for cultural festivals, \
                                                   foundation day celebrations, academic tours, and formal events.</p>
                                                
                                                <p>With multiple event spaces including courtyards, function halls, and open plazas, the resort can accommodate 
                                                   intimate gatherings of 50–100 guests or larger events up to 500 guests. Its scenic pathways and historic ambiance 
                                                   make it perfect for photo opportunities, cultural programs, and immersive event experiences.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                    <button type="button" class="btn btn-default closebtn" data-dismiss="modal">Close</button><p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="subcontent col-md-8">
                            <h1 class="title">Las Casas Filipinas de Acuzar</h1>
                            <p class="location">Barangay Maligaya, Bagac Bataan 2105</p>
                            <p class="definition">The uber venue is our latest venture, bringing to life a traditional Set in Bagac, Bataan, Las Casas Filipinas de Acuzar 
                                                  is a beautifully restored heritage resort featuring Spanish-era houses and architecture. This venue provides a unique and 
                                                  aesthetic backdrop for cultural festivals, foundation day celebrations, academic tours, and formal events..</p>
                            <hr class="customline3">   
                            <button type="button" class="btn btn-default btn-md" data-toggle="modal" data-target="#munich">
                            More Details  <span class="glyphicon glyphicon-new-window" aria-hidden="true"></span> 
                            </button>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <?php require 'utils/footer.php'; ?>
    </body>
</html>
