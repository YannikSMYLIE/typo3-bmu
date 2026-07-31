CREATE TABLE tt_content (
    links int(11) unsigned NOT NULL default '0',
    links_orientation varchar(255) NOT NULL default 'text-start',
);

#
# Table structure for table 'tx_fpbasetemplate_domain_model_link'
#
CREATE TABLE tx_fpbasetemplate_domain_model_link (
    content_element int(11) unsigned NOT NULL default '0',
    link varchar(255) DEFAULT '' NOT NULL,
    button_text varchar(255) DEFAULT '' NOT NULL,
    button_class varchar(255) DEFAULT '' NOT NULL,
    tablenames varchar(255) DEFAULT 'tt_content' NOT NULL,
);
