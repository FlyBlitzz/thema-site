'<?php use Joomla\CMS\Uri\Uri; ?>'
var base_url='<?php echo Uri::root();?>';

var tourot=new Tour({
    name: "tourot",
    steps: [
		{
            element: "#mo_ldap_ldapconfig_tab",
            title: "LDAP Configuration",
            content: "Here you can configure the LDAP Server and user search. You can test the configuration as well.",
            backdrop:'body',
            backdropPadding:'6',
            onNext: function(){                         
                            
    		jQuery('a[href="#signinsettings"]').click();	
        },                                   

        },{
            element: "#mo_ldap_signinsettings_tab",
            title: "Sign-in Settings",
            content: "Once you configure the LDAP configuration and Attribute Mapping you can enable login using LDAP option to allow users to perform login using AD/LDAP Server credentials or to log in using only their Joomla credentials",
            backdrop:'body',
            backdropPadding:'6',
			onPrev: function(){                
			    jQuery('a[href="#ldapconfiguration"]').click();	
            },
            onNext: function(){                                        
				jQuery('a[href="#attributerolemapping"]').click();	
            },
        },
		{
            element: "#mo_ldap_attribute_mapping_tab",
            title: "Attribute Mapping",
            content: "Here you can map the different LDAP attributes with the Joomla user profile fields.",
            backdrop:'body',
            backdropPadding:'6',
            onPrev: function(){                  
			    jQuery('a[href="#signinsettings"]').click();	
            },
						onNext: function(){
                           
							jQuery('a[href="#rolemapping"]').click();	
                        }
                        

                    },{
                        element: "#mo_ldap_group_mapping",
                        title: "Role/Group Mapping",
                        content: "Here you can define the site access level for the user based on the LDAP security groups.",
                        backdrop:'body',
                        backdropPadding:'6',
                        onNext: function(){
                            
							jQuery('a[href="#addons"]').click();	
                        },
                        onPrev: function(){                         
                            
							jQuery('a[href="#attributerolemapping"]').click();								
                        }


                    },{
                        element: "#mo_ldap_addons_tab",
                        title: "Add-ons",
                        content: "Following are the Add-ons we support. Also, we customize and create new Add-ons time to time. You can reach out to us for more information.",
                        backdrop:'body',
                        backdropPadding:'6',
                        onNext: function(){
                            
							jQuery('a[href="#licensing"]').click();	
                        },
                        onPrev: function(){                         
                           
							jQuery('a[href="#rolemapping"]').click();	
                        }


                    },{
                        element: "#mo_ldap_licensing_tab",
                        title: "Upgrade",
                        content: " You can find premium features and could upgrade to our premium plans.",
                        backdrop:'body',
                        backdropPadding:'6',
                        onNext: function(){
                           
							jQuery('a[href="#ldapconfiguration"]').click();	
                        },
                        onPrev: function(){                         
                            
							jQuery('a[href="#addons"]').click();	
                        }
                        
                    },
					  {
                        element: "#ldapconfigtabyour",
                        title: "Overall Tour Button",
                        content: "Click here to know what each tab does.",
                        backdrop:'body',
                        backdropPadding:'6',
                       onPrev: function(){                          
                           
							jQuery('a[href="#licensing"]').click();	
                        }
                    },{
                        element: "#mo_ldap_to_tourend",
                        title: "Overall Tour Button",
                        content: "Click here to know what each tab does.",
                        backdrop:'body',
                        backdropPadding:'6',
                       
                    },{
                        element: "#mo_ldap_ot_tourconfig",
                        title: "Restart Tour Button",
                        content: "Each tab contains Start Tour button to know what the following tab does.",
                        backdrop:'body',
                        backdropPadding:'6',
                       
                    },
                    ]
                    
                });
				
	 var tourin=new Tour({
                name: "tourin",
                steps: [
					{
                        element: "#mo_ldap_ldapconfig_tab",
                        title: "LDAP Configuration",
                        content: "Here you can configure the LDAP Server and user search. You can test the configuration as well.",
                        backdrop:'body',
                        backdropPadding:'6',
                        onNext: function(){                         
                           
                            jQuery('a[href="#attributerolemapping"]').click();		
                        },
                        
                        

                    },
					{
                        element: "#mo_ldap_attribute_mapping_tab",
                        title: "Attribute Mapping",
                        content: "Here you can map the different LDAP attributes with the Joomla user profile fields.",
                        backdrop:'body',
                        backdropPadding:'6',
                        onPrev: function(){
                           
                            jQuery('a[href="#ldapconfiguration"]').click();	
                        },
						onNext: function(){
                          
							jQuery('a[href="#signinsettings"]').click();	
                           
                        }
                        

                    },
                    {
                        element: "#mo_ldap_signinsettings_tab",
                        title: "Sign-in Settings",
                        content: "Once you configure the LDAP configuration and Attribute Mapping you can enable login using LDAP option to allow user to perform login using AD credentials.",
                        backdrop:'body',
                        backdropPadding:'6',
						onPrev: function(){
                        
							jQuery('a[href="#attributerolemapping"]').click();	
                        },
                        onNext: function(){                         
                           
							jQuery('a[href="#rolemapping"]').click();
                        },
                        
                        

                    },
                    {
                        element: "#mo_ldap_group_mapping",
                        title: "Role/Group Mapping",
                        content: "Here you can define the site access level for the user based on the LDAP security groups.",
                        backdrop:'body',
                        backdropPadding:'6',
                        onNext: function(){
                           
							jQuery('a[href="#addons"]').click();								
                        },
                        onPrev: function(){                         
                         
							jQuery('a[href="#attributerolemapping"]').click();	
                        }


                    },{
                        element: "#mo_ldap_addons_tab",
                        title: "Add-ons",
                        content: "Following are the Add-ons we support. Also, we customize and create new Add-ons time to time. You can reach out to us for more information.",
                        backdrop:'body',
                        backdropPadding:'6',
                        onNext: function(){
                         
							jQuery('a[href="#licensing"]').click();	
                        },
                        onPrev: function(){                         
                         
							jQuery('a[href="#rolemapping"]').click();	
                        }


                    },{
                        element: "#mo_ldap_licensing_tab",
                        title: "upgrade.",
                        content: " You can find premium features and could upgrade to our premium plans.",
                        backdrop:'body',
                        backdropPadding:'6',
                        onNext: function(){
                           
							jQuery('a[href="#ldapconfiguration"]').click();							   
                        },
                        onPrev: function(){                         
                          
							jQuery('a[href="#addons"]').click();	
                        }
                        
                    },
					  {
                        element: "#ldapconfigtabyour",
                        title: "Overall Tour Button",
                        content: "Click here to know what each tab does.",
                        backdrop:'body',
                        backdropPadding:'6',
                       onPrev: function(){                          
                           
								jQuery('a[href="#licensing"]').click();	
                        }
                    },{
                        element: "#mo_ldap_to_tourend",
                        title: "Overall Tour Button",
                        content: "Click here to know what each tab does.",
                        backdrop:'body',
                        backdropPadding:'6',
                       
                    },{
                        element: "#mo_ldap_ot_tourconfig",
                        title: "Restart Tour Button",
                        content: "Each tab contains Start Tour button to know what the following tab does.",
                        backdrop:'body',
                        backdropPadding:'6',
                       
                    },
                    ]
                    
                });
                
       tourin.init();
       tourin.start();   
		
		
    
        var tourcon=new Tour({
            name: "tourcon",
            steps: [
                   {
                    element: "#mo_ldap_directory_server_type",
                    title: "Directory Server",
                    content: "Select your Active Directory/LDAP Server to which you want to connect to.",
                    backdrop:'body',
                    backdropPadding:'6',
                  },
                  {
                    element: "#ldapserverurl",
                    title: "LDAP Server URL",
                    content: "Enter the URL or IP address of the Active Directory/LDAP Server along with the port number to allow the plugin to connect to the Active Directory/LDAP Server.",
                    backdrop:'body',
                    backdropPadding:'6',
                  },
				  {
                    element: "#mo_ldap_server_account_dn",
                    title: "Service Account DN(Distinguished Name)",
                    content: "Enter the Username/Distinguished Name of Directory Service account which will be used to establish a connection.",
                    backdrop:'body',
                    backdropPadding:'6',   
                  },{
                    element: "#mo_ldap_server_account_dnpwd",
                    title: "Service Account DN Password",
                    content: "Enter the password of Directory Service Account.",
                    backdrop:'body',
                    backdropPadding:'6',
                },{
                    element: "#ldapsearchbase",
                    title: "Search Base",
                    content: "Enter the Distinguished Name of Directory Container which contains all the users who will authenticate to the site.",
                    backdrop:'body',
                    backdropPadding:'6',     
                },
				{
                    element: "#mo_ldap_username_attribute",
                    title: "Username Attribute",
                    content: "Enter the LDAP attribute which will be used by Directory users to login.",
                    backdrop:'body',
                    backdropPadding:'6',      
                },{
                    element: "#mo_ldap_test_configuration",
                    title: "Test Authentication",
                    content: "Check the user authentication by entering the user credentials. Use the configured username attribute for testing.",
                    backdrop:'body',
                    backdropPadding:'6',       
                },{
                    element: "#mo_ldap_enable_both_login_form",
                    title: "Enable LDAP login",
                    content: "Enable authentication with Directory credentials.",
                    backdrop:'body',
                    backdropPadding:'6',     
                },{
                    element: "#mo_ldap_ot_tourconfig",
                    title: "Restart Tour Button",
                    content: "Click here to know how to configure the following tab.",
                    backdrop:'body',
                    backdropPadding:'6',       
                }
                ]
                    
        });
 
 
			
    
    var tourattr=new Tour({
        name: "tourattr",
        steps: [
			{
                element: "#mo_ldap_username",
                title: "UserName",
                content: "Assign the Active Directory attribute which contains the username. Make sure you don't alter or delete once you delegate.",
                backdrop:'body',
                backdropPadding:'6',
            },{
                element: "#mo_ldap_email",
                title: "Email",
                content: "Assign the attribute from Active Directory which contains email-Id format.",
                backdrop:'body',
                backdropPadding:'6',           
            },
            {
                element: "#mo_ldap_name",
                title: "Name",
                content: "Assign the attribute from Active Directory which contains name.",
                backdrop:'body',
                backdropPadding:'6',        
            },{
                element: "#mo_ldap_ot_tourattr",
                title: "Restart Tour Button",
                content: "Click here to know how to configure the following tab.",
                backdrop:'body',
                backdropPadding:'6',         
                }
            ]
    });
				
			
	var tourrole=new Tour({
        name: "tourrole",
        steps: [
	    	{
                element: "#mo_ldap_grp_enable",
                title: "Enable Default Group Mapping",
                content: "By enabling the checkbox, while creating / logging-in, users will be assigned some default position.",
                backdrop:'body',
                backdropPadding:'6',
              },{
                element: "#ldapgroup",
                title: "Roles in Joomla",
                content: "Selected role will be assign to the user.",
                backdrop:'body',
                backdropPadding:'6',           
                },{
                element: "#restart_tourroles",
                title: "Restart Tour Button",
                content: "Click here to know how to configure the follwing tab.",
                backdrop:'body',
                backdropPadding:'6',
                       
                }
            ]
                    
});

function mo_ldap_plugin_restart_tourot() {							  
    jQuery('a[href="#ldapconfiguration"]').click();	
   tourot.restart();
}

function mo_ldap_restart_tourcon() {					
	jQuery('a[href="#ldapconfiguration"]').tab('show');	

    const stringArray=['mo_ldap_configuration_step1', 'mo_ldap_configuration_step2', 'mo_ldap_configuration_step3'];
    const detailsElements=document.querySelectorAll('details');
  
    detailsElements.forEach(detailsElement=> {
        if(stringArray.includes(detailsElement.id) && !detailsElement.open) {
        detailsElement.open=true;
      }
    });
    tourcon.restart();
}
			