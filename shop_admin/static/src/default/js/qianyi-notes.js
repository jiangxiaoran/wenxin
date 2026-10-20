/**
 *	Neon Notes Script
 *
 *	Developed by Arlind Nushi - www.laborator.co
 */

var qianyiNotes = qianyiNotes || {};

;(function($, window, undefined)
{
	"use strict";

	$(window).load(function()
	{
		qianyiNotes.$container = $(".notes-env");

		$.extend(qianyiNotes, {
			isPresent: qianyiNotes.$container.length > 0,

			noTitleText: "Untitled",
			noDescriptionText: "(No content)",


			$currentNote: $(null),
			$currentNoteTitle: $(null),
			$currentNoteDescription: $(null),
			$currentNoteContent: $(null),

			addNote: function()
			{
				var $note = $('<li><a href="#"><strong></strong><span></li></a></li>');

				$note.append('<div class="content"></div>').append('<button class="note-close">&times;</button>');

				$note.find('strong').html(qianyiNotes.noTitleText);
				$note.find('span').html(qianyiNotes.noDescriptionText);

				qianyiNotes.$notesList.prepend($note);

				TweenMax.set($note, {autoAlpha: 0});

				var tl = new TimelineMax();

				tl.append( TweenMax.to($note, .10, {css: {autoAlpha: 1}}) );
				tl.append( TweenMax.to($note, .15, {css: {autoAlpha: .8}}) );
				tl.append( TweenMax.to($note, .15, {css: {autoAlpha: 1}}) );

				qianyiNotes.$notesList.find('li').removeClass('current');
				$note.addClass('current');

				qianyiNotes.$writePadTxt.focus();

				qianyiNotes.checkCurrentNote();
			},

			checkCurrentNote: function()
			{
				var $current_note = qianyiNotes.$notesList.find('li.current').first();

				if($current_note.length)
				{
					qianyiNotes.$currentNote             = $current_note;
					qianyiNotes.$currentNoteTitle        = $current_note.find('strong');
					qianyiNotes.$currentNoteDescription  = $current_note.find('span');
					qianyiNotes.$currentNoteContent      = $current_note.find('.content');

					qianyiNotes.$writePadTxt.val( $.trim( qianyiNotes.$currentNoteContent.html() ) ).trigger('autosize.resize');;
				}
				else
				{
					var first = qianyiNotes.$notesList.find('li:first:not(.no-notes)');

					if(first.length)
					{
						first.addClass('current');
						qianyiNotes.checkCurrentNote();
					}
					else
					{
						qianyiNotes.$writePadTxt.val('');
						qianyiNotes.$currentNote = $(null);
						qianyiNotes.$currentNoteTitle = $(null);
						qianyiNotes.$currentNoteDescription = $(null);
						qianyiNotes.$currentNoteContent = $(null);
					}
				}
			},

			updateCurrentNoteText: function()
			{
				var text = $.trim( qianyiNotes.$writePadTxt.val() );

				if(qianyiNotes.$currentNote.length)
				{
					var title = '',
						description = '';

					if(text.length)
					{
						var _text = text.split("\n"), currline = 1;

						for(var i=0; i<_text.length; i++)
						{
							if(_text[i])
							{
								if(currline == 1)
								{
									title = _text[i];
								}
								else
								if(currline == 2)
								{
									description = _text[i];
								}

								currline++;
							}

							if(currline > 2)
								break;
						}
					}

					qianyiNotes.$currentNoteTitle.text( title.length ? title : qianyiNotes.noTitleText );
					qianyiNotes.$currentNoteDescription.text( description.length ? description : qianyiNotes.noDescriptionText );
					qianyiNotes.$currentNoteContent.text( text );
				}
				else
				if(text.length)
				{
					qianyiNotes.addNote();
				}
			}
		});

		// Mail Container Height fit with the document
		if(qianyiNotes.isPresent)
		{
			qianyiNotes.$notesList = qianyiNotes.$container.find('.list-of-notes');
			qianyiNotes.$writePad = qianyiNotes.$container.find('.write-pad');
			qianyiNotes.$writePadTxt = qianyiNotes.$writePad.find('textarea');

			qianyiNotes.$addNote = qianyiNotes.$container.find('#add-note');

			qianyiNotes.$addNote.on('click', function(ev)
			{
				qianyiNotes.addNote();
			});

			qianyiNotes.$writePadTxt.on('keyup', function(ev)
			{
				qianyiNotes.updateCurrentNoteText();
			});

			qianyiNotes.checkCurrentNote();

			qianyiNotes.$notesList.on('click', 'li a', function(ev)
			{
				ev.preventDefault();

				qianyiNotes.$notesList.find('li').removeClass('current');
				$(this).parent().addClass('current');

				qianyiNotes.checkCurrentNote();


			});

			qianyiNotes.$notesList.on('click', 'li .note-close', function(ev)
			{
				ev.preventDefault();

				var $note = $(this).parent();

				var tl = new TimelineMax();

				tl.append(
					TweenMax.to($note, .15, {css: {autoAlpha: 0}, onComplete: function()
					{
						$note.remove();
						qianyiNotes.checkCurrentNote();
					}})
				);
			});
		}
	});

})(jQuery, window);

