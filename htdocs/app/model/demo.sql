UPDATE User
	SET pp_path = "koenigsegg-logo.png"
	WHERE email = "koenimail";

INSERT INTO Ad (id, seller_email, is_used, make, model, original_price, description)
	VALUES (1, "koenimail", TRUE, "Koenigsegg", "Agera RS", 2000000, "L'Agera RS est le summum de la polyvalence sur route et sur circuit. Elle offre des performances extrêmes et est entièrement homologuée pour la route, conforme aux normes de sécurité, aux normes d'émissions et aux exigences d'homologation dans le monde entier. Elle utilise une technologie de pointe développée dans le cadre de notre programme Koenigsegg One:1 tout en conservant toutes les fonctionnalités des modèles S et R précédents.");
INSERT INTO Picture (ad_id, path)
	VALUES (1, "/user/koenimail/image/koenigsegg-agera-rs.png");

INSERT INTO Ad (id, seller_email, is_used, make, model, original_price)
	VALUES (2, "koenimail", FALSE, "Koenigsegg", "Jesko Attack", 3500000);
INSERT INTO Picture (ad_id, path)
	VALUES (2, "/user/koenimail/image/koenigsegg-jesko-attack.jpg");

INSERT INTO Chat (id, ad_id, seller_email, buyer_email)
	VALUES (1, 1, "koenimail", "limail");
INSERT INTO MMS (sender_email, chat_id, msg_text)
	VALUES ("limail", 1, 'Oh, hi!');
INSERT INTO MMS (sender_email, chat_id, msg_text)
	VALUES ("koenimail", 1, "Bonjour et bienvenue chez Koenigsegg Automotive AB.\nComment puis-je vous assister aujourd'hui ?");
INSERT INTO MMS (sender_email, chat_id, msg_text)
	VALUES ("limail", 1, "Je voudrai celui, svp.");
INSERT INTO Attachment (mms_id, type, name)
	VALUES (3, "image", "koenigsegg-agera-rs.png");
INSERT INTO MMS (sender_email, chat_id, msg_text)
	VALUES ("koenimail", 1, "Désolé, celui-ci n'est actuellement pas disponible.\nVoulez-vous vous inscrire sur la liste d'attente ?");
INSERT INTO Favorite (user_email, ad_id)
	VALUES ("limail", 1);
INSERT INTO Favorite (user_email, ad_id)
	VALUES ("limail", 2);

INSERT INTO Forum_Topic(id, author_email, title)
	VALUES(1, "koenimail", "Qu'en pensez-vous de la nouvel Koenigsegg Jesko Absolut");
INSERT INTO Forum_Response(id, topic_id, author_email, content)
	VALUES(1, 1, "limail", "Moins stylé sans les ailerons arrières.")
