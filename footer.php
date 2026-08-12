<head>
<?php
	include 'config.php';
?>
</head>
		<section id="prefooter">
		
				<section class="news">
					<h2>Promo&ccedil;&otilde;es</h2>
					<ul>
                    <?php
                    $sql=mysql_query("SELECT * FROM h_promo ORDER BY id ASC") or die(mysql_error());
                    while($row=mysql_fetch_array($sql)){
						$title=$row['title'];
						$content=$row['content'];
						$date=$row['date'];
                        $status=$row['show'];
                        $shattered = explode("-", $date);
                        $day=$shattered[0];
                        $month=$shattered[1];
                        switch ($month){
                            case '01': $m_text = 'Jan';
                                break;
                            case '02': $m_text = 'Fev';
                                break;
                            case '03': $m_text = 'Mar';
                                break;
                            case '04': $m_text = 'Abr';
                                break;
                            case '05': $m_text = 'Maio';
                                break;
                            case '06': $m_text = 'Jun';
                                break;
                            case '07': $m_text = 'Jul';
                                break;
                            case '08': $m_text = 'Ago';
                                break;
                            case '09': $m_text = 'Set';
                                break;
                            case '10': $m_text = 'Out';
                                break;
                            case '11': $m_text = 'Nov';
                                break;
                            case '12': $m_text = 'Dez';
                                break;
                        }
                    if($status != 0){
                    ?>
						<li>
							<div class="date">
								<p class="month"><?php echo $m_text ?></p>
								<p class="day"><?php echo $day ?></p>
							</div>
							<div class="article">
								<h3 class="promottl"><?php echo utf8_encode($title); ?></h3>
								<p><?php echo utf8_encode($content); ?></p>
							</div>
						</li>
                    <?php
                    }
                    }
                    if($status == 0){
                    ?>
                        <li>
							<div class="article">
								<p>No momento nenhuma promo&ccedil;&atilde;o.</p>
							</div>
						</li>
                    <?php
                    }
                    ?>
					</ul>
				</section>
				
				<section class="news">
					<h2>Contato</h2>
                    <div class="contact">
                    <p class="contact">
                    Fone: (15) 5555.2222 / 1111.3333<br />
                    Rua 15 de Novembro, 36<br />
                    Central Parque - Sorocaba / SP<br /><br />
                    seumail@seuwebsite.com.br
                    </p>
                    </div>
				</section>
				
				<section class="reviews">
					<h2>Frases</h2>
					<div class="carousel">
						<ul>
							<li>
								<p class="review">Todas as formas de governo caem diante da necessidade por p&atilde;o. Para o homem com uma fam&iacute;lia faminta, o p&atilde;o passa em primeiro lugar - antes de seu sindicato, de sua p&aacute;tria, de sua religi&atilde;o.</p>
								<p class="author">John L. Lewis</p>
							</li>
							<li>
								<p class="review">Quem disse que n&atilde;o existe gastronomia brit&acirc;nica? &Eacute; poss&iacute;vel, sim, fazer tr&ecirc;s &oacute;timas refei&ccedil;&otilde;es por dia na Inglaterra. Basta pedir o breakfast tr&ecirc;s vezes por dia.</p>
								<p class="author">William S. Maugham</p>
							</li>
	
						</ul>
					</div>
				</section>
		
		</section>
		
		<footer>
			<ul>
				<li>&copy; 2012 by Wistemax. www.wistemax.com.br.</li>
			</ul>
		</footer>