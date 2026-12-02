import 'bootstrap';
import './navbar-drawer';
import { initBlocks } from './blocks/utils';

const initBlockAnimations = () => {
  const animatedBlocks = document.querySelectorAll( '.has-animation' );
  const observer = new IntersectionObserver(
    ( entries ) => {
      entries.forEach( ( entry ) => {
        if ( entry.isIntersecting ) {
          entry.target.classList.add( 'is-visible' );
        }
      } );
    },
    { threshold: 0.2 }
  );

  animatedBlocks.forEach( ( block ) => observer.observe( block ) );
};

document.addEventListener( 'DOMContentLoaded', () => {
  initBlocks();
  initBlockAnimations();
} );
